<template>
    <div class="mx-5 pt-2 p-5 text-gray-700 bg-white rounded-b-2xl rounded-r-2xl bg-sidebar" v-disable-all="isDisabled">
        <form>
            <!-- Resource Requirements -->
            <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-11 mb-10">
                <div class="flex items-center justify-between">
                    <!-- ICT Project options -->
                    <select @change="changeRRCategory"
                        class="never-disable uppercase mt-4 ml-4 my-1 block w-80 border-gray-400 bg-sidebar text-white rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                        v-model="rr_category">
                        <option value="1">
                            Office Productivity
                        </option>
                        <option value="2">
                            Continuing Costs
                        </option>
                    </select>
                    <div class="flex flex-wrap items-center justify-between">
                        <!-- Filter Section -->
                        <div class="flex flex-wrap items-center">
                            <p class="font-bold text-black text-sm mr-2">
                                <font-awesome-icon icon="fa-solid fa-filter" />Filter by:
                            </p>
                            <!-- Allotment Class -->
                            <select
                                class="never-disable my-1 w-48 border-gray-400 rounded-md text-sm mr-2"
                                v-model="filterByAllotmentClass" @change="triggerFilterByClass" ref="allotmentClassSelect"
                            >
                                <option value="0">Allotment Class</option>
                                <option value="1">Capital Outlay</option>
                                <option value="2">Maintenance and Other Operating Expenses</option>
                            </select>
                            <!-- Item Category -->
                            <select
                                class="never-disable my-1 w-48 border-gray-400 rounded-md text-sm mr-2"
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
                        <div class="flex items-center mt-2 sm:mt-0 ml-auto">
                            <input
                                ref="inputElement"
                                @input="filterTable"
                                v-show="searchExpanded"
                                type="text"
                                v-model="searchQuery"
                                placeholder="Search..."
                                class="never-disable w-full sm:w-auto border border-gray-400 rounded px-3 py-1 mr-2 transition-width duration-300"
                            />
                            <font-awesome-icon
                                icon="fa-solid fa-magnifying-glass"
                                color="#0C6787"
                                class="text-xl mr-3"
                                @click="toggleSearch"
                            />
                            <button
                                type="button"
                                @click="openModal(true)"
                                :disabled="isDisabled"
                                :class="{'cursor-not-allowed': isDisabled}"
                                class="flex-shrink-0 px-5 py-2 bg-sidebar text-white rounded-2xl"
                            >
                                <font-awesome-icon icon="fa-solid fa-plus pr" color="#ffffff" /> Add New
                            </button>
                        </div>
                    </div>
                </div>
                <div class="p-4 max-h-98 overflow-y-auto">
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
                                    <td v-for="yrVal in res_years_val" :key="yrVal" colspan="2" class="mx-5 p-3 text-center text-white border-r-2 border-white">
                                        <b>{{ yrVal }}</b>
                                    </td>
                                </template>
                                <template v-else>
                                    <template v-for="year_n in res_years" :key="year_n">
                                        <td colspan="2" class="mx-5 p-3 text-center text-white border-r-2 border-white">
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
                            <template v-if="resources.length == 0 && checker == true">
                                <tr>
                                    <td :colspan="(res_years*2) + 3"
                                        class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                        Loading data...
                                    </td>
                                </tr>
                            </template>
                            <template v-else-if="resources.length == 0 && checker == false">
                                <tr>
                                    <td :colspan="(res_years*2) + 3"
                                        class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                        No data to display.
                                    </td>
                                </tr>
                            </template>
                            <template v-else>
                                <!-- Display Office Productivity -->
                                <template v-if="rr_category == 1" v-for="(subCategories, category) in resources"
                                    :key="category">
                                    <!-- Row for Category -->
                                    <tr>
                                        <td :colspan="res_years + 3" class="py-1 px-5 text-left align-text-top">{{ category
                                            }}</td>
                                    </tr>
                                    <!-- Rows for Sub-Category-->
                                    <template v-for="(items, subCategory) in subCategories" :key="subCategory">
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
                                                        class="py-3 px-5 font-bold text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                        <span v-if="index == 0">
                                                            <ul class="list-disc pl-16">
                                                                <li>{{ row.item }}</li>
                                                            </ul>
                                                        </span>
                                                    </td>
                                                    <td class="ms-5 py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                        {{ row.office }}</td>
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
                                <!-- Display Continuing Costs -->
                                <template v-if="rr_category == 2" v-for="(categories, main) in resources" :key="main">
                                    <!-- Row for Main -->
                                    <tr>
                                        <td :colspan="res_years + 3"
                                            class="py-1 px-5 text-left align-text-top font-bold underline underline-offset-4 uppercase">
                                            {{ main }}</td>
                                    </tr>
                                    <template v-for="(subCategories, category) in categories" :key="category">
                                        <!-- Row for Category -->
                                        <tr>
                                            <td :colspan="res_years + 3" class="py-1 px-5 text-left align-text-top">{{
                                                category }}</td>
                                        </tr>
                                        <!-- Rows for Sub-Category-->
                                        <template v-for="(items, subCategory) in subCategories" :key="subCategory">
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
                                                            class="py-3 px-5 font-bold text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                            <span v-if="index == 0">
                                                                <ul class="list-disc pl-16">
                                                                    <li>{{ row.item }}</li>
                                                                </ul>
                                                            </span>
                                                        </td>
                                                        <td
                                                            class="ms-5 py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                            {{ row.office }}</td>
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
            <!-- ict organizational structure -->
            <div class=" rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">
                    <p class="font-bold text-black card-title mt-5 ml-5">
                        ICT ORGANIZATIONAL STRUCTURE
                    </p>
                    <hr class="title-hr ml-5" />
                    <!-- existing ict organizational structure -->
                    <div class="bg-white text-sm px-5 py-5 pb-0">

                        <strong class="py-3 text-base mt-4">Existing ICT Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="note-lbl py-3">
                            Draw your existing ICT Organizational Structure.
                            Indicate number of permanent, contractual,
                            outsourced, or project-based manpower by position.
                        </p>

                        <FileUpload :disabled="isDisabled" ref="img_file1" class="bg-transparent overflow-hidden"  :initial-value="existing_ict_org_struct_upload" @file-selected="handleFileSelected_existing"  @error-message="error_msg_exst" @clear-error="clearError('existing_ictos')" @mouseleave="checkAndSaveDraft1('existing_ict_org_struct_upload')"/>
                        <p v-if="errors.existing_ict_org_struct_upload" class="text-red-500 text-sm mt-1 text-error">{{ errors.existing_ict_org_struct_upload[0] }}</p>
                        <p v-if="autosave.existing_ict_org_struct_upload" class="text-gray-500 text-sm italic mt-1"><font-awesome-icon color="blue" icon="fa-solid fa-circle-info"/>{{ autosave.existing_ict_org_struct_upload }}</p>
                        <table class="w-full mt-4">
                            <tbody>
                                <!-- columns (head) -->
                                <tr class="mx-5 p-3 text-white">
                                    <td class="d-none col-5"></td>
                                    <td class="bg-sidebar border-2 py-3 px-5 text-center text-white font-bold col-40">
                                        <b class="uppercase">Permanent Positions</b>
                                    </td>
                                    <td class="bg-sidebar border-2 py-3 px-5 text-center text-white font-bold col-25">
                                        <b class="uppercase">Salary Grade</b>
                                    </td>
                                    <td class="bg-sidebar border-2 py-3 px-5 text-center text-white font-bold col-25">
                                        <b class="uppercase">No. of Personnel</b>
                                    </td>
                                    <td class="col-5"></td>
                                </tr>
                                <tr v-for="(item, index) in exist_permanent_pos" :key="index" class="mx-5 p-3">
                                    <td class="hidden">
                                        <input type="hidden" v-model="item.prmnt_pos_id"/>
                                    </td>
                                    <td class="text-center w-1/8 border-gray-300 border-2 p-0">
                                        <!-- v-select dropdown -->
                                        <v-select
                                            :clearable="false"
                                            :options="listPositions"
                                            v-model="item.prmnt_pos_desc"
                                            :disabled="isDisabled"
                                            class="custom-v-select w-full text-center placeholder-gray-400 placeholder-opacity-75 text-sm"
                                            id="prmnt_pos_desc"
                                            label="label"
                                            :reduce="label => label.value"
                                            @update:modelValue="(value) => handleSelectChangePosDesc(value, 'exist_prmnt', 'prmnt_pos_desc', `exist_permanent_pos.${index}.prmnt_pos_desc`, item.prmnt_pos_id, index)"
                                        />
                                            <p v-if="errors_pos[`exist_permanent_pos.${index}.prmnt_pos_desc`]" class="text-left text-red-500 text-sm mt-1 text-error ml-2">{{ errors_pos[`exist_permanent_pos.${index}.prmnt_pos_desc`][0] }} </p>
                                    </td>
                                    <td class="text-center w-1/8 border-gray-300 border-2">
                                        <input
                                            v-model="item.prmnt_pos_sg" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                            class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                            @blur="checkAndSaveDraft('exist_prmnt', 'prmnt_pos_sg',`exist_permanent_pos.${index}.prmnt_pos_sg`, item.prmnt_pos_id, index)" placeholder="Salary Grade" @input="handleInput($event, item, `exist_permanent_pos.${index}.prmnt_pos_sg`, 'prmnt_pos_sg','pos', index)"/>
                                            <p v-if="errors_pos[`exist_permanent_pos.${index}.prmnt_pos_sg`]" class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors_pos[`exist_permanent_pos.${index}.prmnt_pos_sg`][0] }} </p>
                                    </td>
                                    <td class="text-center w-1/8 border-gray-300 border-2">
                                        <input
                                            v-model="item.prmnt_pos_personnel" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                            class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                            @blur="checkAndSaveDraft('exist_prmnt', 'prmnt_pos_personnel', `exist_permanent_pos.${index}.prmnt_pos_personnel`, item.prmnt_pos_id, index)" placeholder="No. of Personnel" @input="handleInput($event, item, `exist_permanent_pos.${index}.prmnt_pos_personnel`, 'prmnt_pos_personnel','pos', index)"/>
                                            <p v-if="errors_pos[`exist_permanent_pos.${index}.prmnt_pos_personnel`]" class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors_pos[`exist_permanent_pos.${index}.prmnt_pos_personnel`][0] }} </p>
                                    </td>
                                    <!-- Button add and minus -->
                                    <td class="text-center" v-if="index === exist_permanent_pos.length - 1">
                                        <font-awesome-icon icon="fa-solid fa-circle-plus"
                                            :class="['text-xl mt-4', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                                    style="color: #0B6687"
                                            @click="!isDisabled && addRowPermanent(index, 'existing_permanent')" />
                                    </td>
                                    <td class="text-center" v-if="index < exist_permanent_pos.length - 1">
                                        <font-awesome-icon icon="fa-solid fa-circle-minus"
                                        :class="['text-xl mt-4', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                                    style="color: #0B6687"
                                            @click="!isDisabled && removeRowPosition(index, item.prmnt_pos_id,'existing_permanent')" />
                                    </td>
                                </tr>
                                <!-- Total Existing Permanent Positions -->
                                <tr class="mx-5 p-3 text-black">
                                    <td class="d-none"></td>
                                    <td class="bg-gray-300 border-2 py-3 px-5"></td>
                                    <td class="bg-gray-300 border-2 py-3 px-5 mr-2 text-right text-black font-bold">
                                        <b class="uppercase">Total:</b>
                                    </td>
                                    <td class="bg-gray-300 border-2 py-3 px-5 text-center text-black font-bold">
                                        {{ totalExistingPermanent }}
                                    </td>
                                    <td></td>
                                </tr>
                                <p v-if="autosave.autosave_msg_exist_prmnt" class="text-gray-500 text-sm italic ml-2 mt-1"><font-awesome-icon color="blue" icon="fa-solid fa-circle-info"/>{{ autosave.autosave_msg_exist_prmnt }}</p>
                                <tr class="mx-5 p-3 text-white">
                                    <td class="d-none"></td>
                                    <td class="bg-sidebar border-2 py-3 px-5 text-center text-white font-bold">
                                        <b class="uppercase">Contractual Positions</b>
                                    </td>
                                    <td class="bg-sidebar border-2 py-3 px-5 text-center text-white font-bold">
                                        <b class="uppercase">Salary Grade</b>
                                    </td>
                                    <td class="bg-sidebar border-2 py-3 px-5 text-center text-white font-bold">
                                        <b class="uppercase">No. of Personnel</b>
                                    </td>
                                    <td></td>
                                </tr>
                                <tr v-for="(item, index) in exist_contractual_pos" :key="index" class="mx-5 p-3">
                                    <td class="hidden">
                                        <input type="hidden" v-model="item.cos_pos_id"/>
                                    </td>
                                    <td class="text-center w-1/8 border-gray-300 border-2 p-0">
                                        <!-- v-select dropdown -->
                                            <v-select
                                            :clearable="false"
                                            :options="listPositions"
                                            v-model="item.cos_pos_desc"
                                            :disabled="isDisabled"
                                            class="custom-v-select text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                            id="cos_pos_desc"
                                            label="label"
                                            :reduce="label => label.value"
                                            @update:modelValue="(value) => handleSelectChangePosDesc(value, 'exist_cos', 'cos_pos_desc', `exist_contractual_pos.${index}.cos_pos_desc`, item.cos_pos_id, index)"
                                        />
                                            <p v-if="errors_pos[`exist_contractual_pos.${index}.cos_pos_desc`]" class="text-left text-red-500 text-sm mt-1 text-error ml-2">{{ errors_pos[`exist_contractual_pos.${index}.cos_pos_desc`][0] }} </p>
                                    </td>
                                    <td class="text-center w-1/8 border-gray-300 border-2">
                                        <input
                                            v-model="item.cos_pos_sg" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                            class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                            @blur="checkAndSaveDraft('exist_cos', 'cos_pos_sg', `exist_contractual_pos.${index}.cos_pos_sg`, item.cos_pos_id, index)" placeholder="Salary Grade" @input="handleInput($event, item, `exist_contractual_pos.${index}.cos_pos_sg`, 'cos_pos_sg','pos', index)"/>
                                            <p v-if="errors_pos[`exist_contractual_pos.${index}.cos_pos_sg`]" class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors_pos[`exist_contractual_pos.${index}.cos_pos_sg`][0] }} </p>
                                    </td>
                                    <td class="text-center w-1/8 border-gray-300 border-2">
                                        <input
                                            v-model="item.cos_pos_personnel" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                            class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                            @blur="checkAndSaveDraft('exist_cos', 'cos_pos_personnel', `exist_contractual_pos.${index}.cos_pos_personnel`, item.cos_pos_id, index)" placeholder="No. of Personnel" @input="handleInput($event, item, `exist_contractual_pos.${index}.cos_pos_personnel`, 'cos_pos_personnel','pos', index)"/>
                                            <p v-if="errors_pos[`exist_contractual_pos.${index}.cos_pos_personnel`]" class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors_pos[`exist_contractual_pos.${index}.cos_pos_personnel`][0] }} </p>
                                    </td>
                                    <!-- Button add and minus -->
                                    <td class="text-center" v-if="index === exist_contractual_pos.length - 1">
                                        <font-awesome-icon icon="fa-solid fa-circle-plus"
                                            :class="['text-xl mt-4', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                                    style="color: #0B6687"
                                            @click="!isDisabled && addRowContractual(index, 'existing_contractual')" />
                                    </td>
                                    <td class="text-center" v-if="index < exist_contractual_pos.length - 1">
                                        <font-awesome-icon icon="fa-solid fa-circle-minus"
                                        :class="['text-xl mt-4', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                                    style="color: #0B6687"
                                            @click="!isDisabled && removeRowPosition(index, item.cos_pos_id,'existing_contractual')" />
                                    </td>
                                </tr>
                                <!-- Total Existing Contractual Positions -->
                                <tr class="mx-5 p-3 text-black">
                                    <td class="d-none"></td>
                                    <td class="bg-gray-300 border-2 py-3 px-5"></td>
                                    <td class="bg-gray-300 border-2 py-3 px-5 mr-2 text-right text-black font-bold">
                                        <b class="uppercase">Total:</b>
                                    </td>
                                    <td class="bg-gray-300 border-2 py-3 px-5 text-center text-black font-bold">
                                        {{ totalExistingContractual }}
                                    </td>
                                    <td></td>
                                </tr>

                                <tr>
                                    <td colspan="5" class="py-0 border-none text-left">
                                        <p class="text-gray-500 font-semibold text-sm mt-1">
                                            <font-awesome-icon v-if="autosave_loading.existing"
                                                color="blue"
                                                icon="fa-solid fa-arrows-rotate"
                                            /> {{ autosave_loading.existing }}

                                            <font-awesome-icon v-if="autosave.existing"
                                                color="blue"
                                                icon="fa-solid fa-floppy-disk"
                                            /> {{ autosave.existing }}
                                        </p>
                                    </td>
                                </tr>
                                <!-- <p v-if="autosave.autosave_msg_exist_cos" class="text-gray-500 text-sm italic ml-2 mt-1"><font-awesome-icon color="blue" icon="fa-solid fa-circle-info"/>{{ autosave.autosave_msg_exist_cos }}</p> -->
                            </tbody>
                        </table>
                    </div>
                    <!-- proposed ict organizational structure -->
                    <div class="bg-white text-sm px-5 py-5 pb-0 mt-4">
                        <strong class="py-3 text-base mt-4">Proposed ICT Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="note-lbl py-3">
                            Illustrate your proposed ICT Organizational
                            Structure. Indicate number of permanent,
                            contractual, outsourced, or project-based manpower
                            by position.
                        </p>

                        <FileUpload :disabled="isDisabled" ref="img_file2" class="bg-transparent overflow-hidden"  :initial-value="proposed_ict_org_struct_upload" @file-selected="handleFileSelected_proposed"  @error-message="error_msg_prop" @clear-error="clearError('proposed_ictos')" @mouseleave="checkAndSaveDraft2('proposed_ict_org_struct_upload')"/>
                        <p v-if="errors.proposed_ict_org_struct_upload" class="text-red-500 text-sm mt-1 text-error">{{ errors.proposed_ict_org_struct_upload[0] }}</p>
                        <p v-if="autosave.proposed_ict_org_struct_upload" class="text-gray-500 text-sm italic mt-1"><font-awesome-icon color="blue" icon="fa-solid fa-circle-info"/>{{ autosave.proposed_ict_org_struct_upload }}</p>
                        <table class="w-full mt-4">
                            <tbody>
                                <!-- columns (head) -->
                                <tr class="mx-5 p-3 text-white">
                                    <td class="d-none col-5"></td>
                                    <td class="bg-sidebar border-2 py-3 px-5 text-center text-white font-bold  col-40">
                                        <b class="uppercase">Permanent Positions</b>
                                    </td>
                                    <td class="bg-sidebar border-2 py-3 px-5 text-center text-white font-bold col-25">
                                        <b class="uppercase">Salary Grade</b>
                                    </td>
                                    <td class="bg-sidebar border-2 py-3 px-5 text-center text-white font-bold col-25">
                                        <b class="uppercase">No. of Personnel</b>
                                    </td>
                                    <td class="col-5"></td>
                                </tr>
                                <tr v-for="(item, index) in prop_permanent_pos" :key="'prop-perm-' + index" class="mx-5 p-3">
                                    <td class="text-center w-1/8 border-gray-300 border-2 p-0">
                                        <!-- v-select dropdown -->
                                        <v-select
                                            :clearable="false"
                                            :options="listPositions"
                                            v-model="item.prmnt_pos_desc2"
                                            :disabled="isDisabled"
                                            class="custom-v-select text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                            id="prmnt_pos_desc2"
                                            label="label"
                                            :reduce="label => label.value"
                                            @update:modelValue="(value) => handleSelectChangePosDesc(value, 'prop_prmnt', 'prmnt_pos_desc2', `prop_permanent_pos.${index}.prmnt_pos_desc2`, item.prmnt_pos_id2, index)"
                                        />
                                            <p v-if="errors_pos[`prop_permanent_pos.${index}.prmnt_pos_desc2`]" class="text-left text-red-500 text-sm mt-1 text-error ml-2">{{ errors_pos[`prop_permanent_pos.${index}.prmnt_pos_desc2`][0] }} </p>
                                    </td>
                                    <td class="text-center w-1/8 border-gray-300 border-2">
                                        <input
                                            v-model="item.prmnt_pos_sg2" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                            class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                            @blur="checkAndSaveDraft('prop_prmnt', 'prmnt_pos_sg2', `prop_permanent_pos.${index}.prmnt_pos_sg2`, item.prmnt_pos_id2, index)" placeholder="Salary Grade" @input="handleInput($event, item, `prop_permanent_pos.${index}.prmnt_pos_sg2`, 'prmnt_pos_sg2','pos', index)"/>
                                            <p v-if="errors_pos[`prop_permanent_pos.${index}.prmnt_pos_sg2`]" class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors_pos[`prop_permanent_pos.${index}.prmnt_pos_sg2`][0] }} </p>
                                    </td>
                                    <td class="text-center w-1/8 border-gray-300 border-2">
                                        <input
                                            v-model="item.prmnt_pos_personnel2" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                            class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                            @blur="checkAndSaveDraft('prop_prmnt', 'prmnt_pos_personnel2', `prop_permanent_pos.${index}.prmnt_pos_personnel2`, item.prmnt_pos_id2, index)" placeholder="No. of Personnel" @input="handleInput($event, item, `prop_permanent_pos.${index}.prmnt_pos_personnel2`, 'prmnt_pos_personnel2','pos', index)"/>
                                            <p v-if="errors_pos[`prop_permanent_pos.${index}.prmnt_pos_personnel2`]" class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors_pos[`prop_permanent_pos.${index}.prmnt_pos_personnel2`][0] }} </p>
                                    </td>
                                    <!-- Button add and minus -->
                                    <td class="text-center" v-if="index === prop_permanent_pos.length - 1">
                                        <font-awesome-icon icon="fa-solid fa-circle-plus"
                                            :class="['text-xl mt-4', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                                    style="color: #0B6687"
                                            @click="!isDisabled && addRowPermanent(index, 'proposed_permanent')" />
                                    </td>
                                    <td class="text-center" v-if="index < prop_permanent_pos.length - 1">
                                        <font-awesome-icon icon="fa-solid fa-circle-minus"
                                        :class="['text-xl mt-4', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                                    style="color: #0B6687"
                                            @click="!isDisabled && removeRowPosition(index, item.prmnt_pos_id2,'proposed_permanent')" />
                                    </td>
                                </tr>
                                <!-- Total Proposed Permanent Positions -->
                                <tr class="mx-5 p-3 text-black">
                                    <td class="d-none"></td>
                                    <td class="bg-gray-300 border-2 py-3 px-5"></td>
                                    <td class="bg-gray-300 border-2 py-3 px-5 mr-2 text-right text-black font-bold">
                                        <b class="uppercase">Total:</b>
                                    </td>
                                    <td class="bg-gray-300 border-2 py-3 px-5 text-center text-black font-bold">
                                        {{ totalPropPermanent }}
                                    </td>
                                    <td></td>
                                </tr>
                                <p v-if="autosave.autosave_msg_prop_prmnt" class="text-gray-500 text-sm italic ml-2 mt-1"><font-awesome-icon color="blue" icon="fa-solid fa-circle-info"/>{{ autosave.autosave_msg_prop_prmnt }}</p>
                                <tr class="mx-5 p-3 text-white">
                                    <td class="d-none"></td>
                                    <td class="bg-sidebar border-2 py-3 px-5 text-center text-white font-bold">
                                        <b class="uppercase">Contractual Positions</b>
                                    </td>
                                    <td class="bg-sidebar border-2 py-3 px-5 text-center text-white font-bold">
                                        <b class="uppercase">Salary Grade</b>
                                    </td>
                                    <td class="bg-sidebar border-2 py-3 px-5 text-center text-white font-bold">
                                        <b class="uppercase">No. of Personnel</b>
                                    </td>
                                </tr>
                                <tr v-for="(item, index) in prop_contractual_pos" :key="index" class="mx-5 p-3">
                                    <td class="hidden">
                                        <input type="hidden" v-model="item.cos_pos_id2"/>
                                    </td>
                                    <td class="text-center w-1/8 border-gray-300 border-2 p-0">
                                        <!-- v-select dropdown -->
                                        <v-select
                                            :clearable="false"
                                            :options="listPositions"
                                            v-model="item.cos_pos_desc2"
                                            :disabled="isDisabled"
                                            class="custom-v-select text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                            id="cos_pos_desc2"
                                            label="label"
                                            :reduce="label => label.value"
                                            @update:modelValue="(value) => handleSelectChangePosDesc(value, 'prop_cos', 'cos_pos_desc2', `prop_contractual_pos.${index}.cos_pos_desc2`, item.cos_pos_id2, index)"
                                        />
                                            <p v-if="errors_pos[`prop_contractual_pos.${index}.cos_pos_desc2`]" class="text-left text-red-500 text-sm mt-1 text-error ml-2">{{ errors_pos[`prop_contractual_pos.${index}.cos_pos_desc2`][0] }} </p>
                                    </td>
                                    <td class="text-center w-1/8 border-gray-300 border-2">
                                        <input
                                            v-model="item.cos_pos_sg2" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                            class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                            @blur="checkAndSaveDraft('prop_cos', 'cos_pos_sg2', `prop_contractual_pos.${index}.cos_pos_sg2`, item.cos_pos_id2, index)" placeholder="Salary Grade" @input="handleInput($event, item, `prop_contractual_pos.${index}.cos_pos_sg2`, 'cos_pos_sg2','pos', index)"/>
                                            <p v-if="errors_pos[`prop_contractual_pos.${index}.cos_pos_sg2`]" class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors_pos[`prop_contractual_pos.${index}.cos_pos_sg2`][0] }} </p>
                                    </td>
                                    <td class="text-center w-1/8 border-gray-300 border-2">
                                        <input
                                            v-model="item.cos_pos_personnel2" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                            class="border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                            @blur="checkAndSaveDraft('prop_cos', 'cos_pos_personnel2', `prop_contractual_pos.${index}.cos_pos_personnel2`, item.cos_pos_id2, index)" placeholder="No. of Personnel" @input="handleInput($event, item, `prop_contractual_pos.${index}.cos_pos_personnel2`, 'cos_pos_personnel2','pos', index)"/>
                                            <p v-if="errors_pos[`prop_contractual_pos.${index}.cos_pos_personnel2`]" class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors_pos[`prop_contractual_pos.${index}.cos_pos_personnel2`][0] }} </p>
                                    </td>
                                    <!-- Button add and minus -->
                                    <td class="text-center" v-if="index === prop_contractual_pos.length - 1">
                                        <font-awesome-icon icon="fa-solid fa-circle-plus"
                                            :class="['text-xl mt-4', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                                    style="color: #0B6687"
                                            @click="!isDisabled && addRowContractual(index, 'proposed_contractual')" />
                                    </td>
                                    <td class="text-center" v-if="index < prop_contractual_pos.length - 1">
                                        <font-awesome-icon icon="fa-solid fa-circle-minus"
                                        :class="['text-xl mt-4', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                                    style="color: #0B6687"
                                            @click="!isDisabled && removeRowPosition(index, item.cos_pos_id2,'proposed_contractual')" />
                                    </td>
                                </tr>
                                <!-- Total Proposed Contractual Positions -->
                                <tr class="mx-5 p-3 text-black">
                                    <td class="d-none"></td>
                                    <td class="bg-gray-300 border-2 py-3 px-5"></td>
                                    <td class="bg-gray-300 border-2 py-3 px-5 mr-2 text-right text-black font-bold">
                                        <b class="uppercase">Total:</b>
                                    </td>
                                    <td class="bg-gray-300 border-2 py-3 px-5 text-center text-black font-bold">
                                        {{ totalPropContractual }}
                                    </td>
                                    <td></td>
                                </tr>

                                <tr>
                                    <td colspan="5" class="py-0 border-none text-left">
                                        <p class="text-gray-500 font-semibold text-sm mt-1">
                                            <font-awesome-icon v-if="autosave_loading.proposed"
                                                color="blue"
                                                icon="fa-solid fa-arrows-rotate"
                                            /> {{ autosave_loading.proposed }}

                                            <font-awesome-icon v-if="autosave.proposed"
                                                color="blue"
                                                icon="fa-solid fa-floppy-disk"
                                            /> {{ autosave.proposed }}
                                        </p>
                                    </td>
                                </tr>
                                <!-- <p v-if="autosave.autosave_msg_prop_cos" class="text-gray-500 text-sm italic ml-2 mt-1"><font-awesome-icon color="blue" icon="fa-solid fa-circle-info"/>{{ autosave.autosave_msg_prop_cos }}</p> -->
                            </tbody>
                        </table>
                    </div>
                    <!-- placement of the proposed ict organizational structure in the agency organizational chart -->
                    <div class="bg-white text-sm px-5 py-5 pb-0 mt-4 mb-8">

                        <strong class="py-3 text-base mt-4">Placement of the Proposed ICT Organizational Structure in the
                            Agency Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="note-lbl py-3">
                            Show how your proposed ICT organizational
                            structure will be placed in the Organizational
                            Chart. Specify what office will have direct
                            supervision and control over it.
                        </p>

                        <FileUpload :disabled="isDisabled" ref="img_file3" class="bg-transparent overflow-hidden"  :initial-value="placement_ict_org_struct_upload" @file-selected="handleFileSelected_placement"  @error-message="error_msg_plmnt" @clear-error="clearError('placement_ictos')" @mouseleave="checkAndSaveDraft3('placement_ict_org_struct_upload')"/>
                        <p v-if="errors.placement_ict_org_struct_upload" class="text-red-500 text-sm mt-1 text-error">{{ errors.placement_ict_org_struct_upload[0] }}</p>

                        <p class="text-gray-500 font-semibold text-sm mt-1">
                            <font-awesome-icon v-if="autosave_loading.placement"
                                color="blue"
                                icon="fa-solid fa-arrows-rotate"
                            /> {{ autosave_loading.placement }}

                            <font-awesome-icon v-if="autosave.placement"
                                color="blue"
                                icon="fa-solid fa-floppy-disk"
                            /> {{ autosave.placement }}
                        </p>
                        <!-- <p v-if="autosave.placement_ict_org_struct_upload" class="text-gray-500 text-sm italic mt-1"><font-awesome-icon color="blue" icon="fa-solid fa-circle-info"/>{{ autosave.placement_ict_org_struct_upload }}</p> -->
                    </div>
                </div>
            </div>
            <div class="mb-6"></div>
            <div class="flex flex-row justify-end mt-12">
                <!-- Save button -->
                <button type="button" :class="{'cursor-not-allowed': isDisabled}" :disabled="isDisabled"
                    class="inline-flex items-center px-10 py-3 bg-white border border-black rounded-lg font-semibold text-sm text-black capitalize hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150"
                    @click="saveICTStructure" >
                    Save
                </button>
            </div>
        </form>
        <!-- Add Office Productivity -->
        <Modal :show="isOpen_add_op">
            <div class="rounded-pnl sm\:max-w-4xl overflow-auto" v-disable-all="isDisabled">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                            <label>Resource Requirements</label>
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
                        <div class="border-b border-gray-400"></div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">ICT Item</span>
                            <p class="text-xs text-gray-500 mb-2">Indicate the ICT item to be dsiplayed</p>
                            <v-select :options="ictOptions" v-model="frmResReq.rr_ict_item" :disabled="isDisabled"
                                class="my-1 block border-gray-400 w-full rounded-md" id="rr_ict_item" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'rr_ict_item')"
                                >
                            </v-select>
                            <p v-if="errors.rr_ict_item" class="text-red-500 text-sm text-error">{{
                                errors.rr_ict_item[0] }}</p>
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

                            <p v-if="errors.rr_allot_class" class="text-red-500 text-sm text-error">{{
                                errors.rr_allot_class[0]
                                }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Office</span>
                            <p class="text-xs text-gray-500 mb-2">Indicate the location where the ICT items will be
                                displayed
                            </p>
                            <v-select v-model="frmResReq.rr_office" :options="officeOptions" :disabled="isDisabled"
                                class="my-1 block border-gray-400 w-full rounded-md" id="rr_office" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'rr_office')"
                                ></v-select>
                            <p v-if="errors.rr_office" class="text-red-500 text-sm text-error">{{ errors.rr_office[0] }}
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
                                            <!-- <VueDatePicker text-input v-model="frmModICT.ict_yr_from" year-picker hide-input-icon class="mt-2 my-1 block w-72 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"  -->
                                            <VueDatePicker
                                                :config="datepickerConfig"
                                                text-input
                                                year-picker
                                                hide-input-icon
                                                :year-range="yearRange"
                                                auto-apply
                                                :min-date="minDate"
                                                :max-date="maxDate"
                                                class="my-1 block border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                                ref="datepicker"
                                                v-model="item.rr_prop_year" @closed="handleDatePicker(index)" >
                                                <!-- ref="datepicker" @closed="checkDateFrom('ict_yr_from','ict_yr_to')"> -->
                                                <template #clear-icon="">
                                                    <font-awesome-icon icon="fa-solid fa-calendar-days"
                                                        class="input-slot-image mt-1" />
                                                </template>
                                            </VueDatePicker>
                                            <p v-if="errors[`units.${index}.rr_prop_year`]"
                                                class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors[`units.${index}.rr_prop_year`][0] }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <TextInput v-model="item.rr_prop_unit"
                                            @input="handleInput($event, item, `units.${index}.rr_prop_unit`, 'rr_prop_unit', 'frm', index)"
                                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white block w-full rounded-md" />
                                        <p v-if="errors[`units.${index}.rr_prop_unit`]"
                                            class="text-red-500 text-sm mt-1 text-error">
                                            {{ errors[`units.${index}.rr_prop_unit`][0] }}
                                        </p>
                                    </div>
                                    <div class="flex-1">
                                        <TextInput v-model="item.rr_prop_cost"
                                            class="focus:outline-none focus:ring-0 border-0 border-gray-300 square-md shadow-none  bg-white w-full block rounded-md"
                                            placeholder="Amount in Peso (₱)"
                                            @input="handleInput($event, item, `units.${index}.rr_prop_cost`, 'rr_prop_cost', 'frm')"
                                            readonly />
                                        <!-- @blur="formatAmount(item, 'rr_prop_cost')" -->
                                        <p v-if="errors[`units.${index}.rr_prop_cost`]"
                                            class="text-red-500 text-sm mt-1 text-error">
                                            {{ errors[`units.${index}.rr_prop_cost`][0] }} </p>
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
                                <p v-if="errors.ict_exist" class="text-red-500 text-sm text-error">{{
                                errors.ict_exist[0] }}
                            </p>
                            </div>
                            <!-- style="margin-right:0 !important" -->
                            <div class="footer-end">
                                <div class="mt-8  flex flex-row justify-end">
                                    <div v-show="!editMode">
                                        <SecondaryButton class="border-btn text-base mr-2 never-disable" @click="closeModal()">Cancel
                                        </SecondaryButton>
                                        <PrimaryButton type="button" class="bg-sidebar text-base"
                                            @click="saveResourceRequirements" v-show="!editMode">
                                            Save
                                        </PrimaryButton>
                                    </div>
                                    <div class="flex flex-row gap-1" v-show="editMode">
                                        <SecondaryButton class="border-btn text-base" @click="delResReq()" >
                                            Delete
                                        </SecondaryButton>
                                        <PrimaryButton type="button" class="bg-sidebar text-base"
                                            @click="saveResourceRequirements('update')" >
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

        <!-- Add Continuing Costs -->
        <Modal :show="isOpen_add_cc">
            <div class="rounded-pnl sm\:max-w-4xl overflow-auto" v-disable-all="isDisabled">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                            <label>Continuing Costs</label>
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
                        <input type="hidden" v-model="frmResReq.rr_id" />
                        <div class="border-b border-gray-400"></div>
                        <!-- <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Classification</span>
                            <v-select :options="classificationOptions" v-model="frmResReq.rr_classification" :disabled="isDisabled"
                                class="my-1 block border-gray-400 w-full rounded-md" id="rr_classif" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'rr_classif')"
                                >
                            </v-select>
                            <p v-if="errors.rr_classif" class="text-red-500 text-sm text-error">{{ errors.rr_classif[0]
                                }}</p>
                        </div> -->
                        <!-- <div v-if="frmResReq.rr_classification && frmResReq.rr_classification.value == 1"
                            class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Name of Ongoing ICT Project</span>
                            <v-select :options="ongoingProjOptions" v-model="frmResReq.rr_ongoing_proj" :disabled="isDisabled"
                                class="my-1 block border-gray-400 w-full rounded-md" id="rr_ongoing_proj" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'rr_ongoing_proj')"
                                >
                            </v-select>
                            <p v-if="errors.rr_ongoing_proj" class="text-red-500 text-sm text-error">{{
                                errors.rr_ongoing_proj[0] }}</p>
                        </div>
                        <div v-else-if="frmResReq.rr_classification && frmResReq.rr_classification.value == 2"
                            class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Name of Information System / Sub-System</span>
                            <v-select :options="infoSysOptions" v-model="frmResReq.rr_system" :disabled="isDisabled"
                                class="my-1 block border-gray-400 w-full rounded-md" id="rr_system" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'rr_system')"
                                >
                            </v-select>
                            <p v-if="errors.rr_system" class="text-red-500 text-sm text-error">{{ errors.rr_system[0] }}
                            </p>
                        </div>
                        <div v-else-if="frmResReq.rr_classification && frmResReq.rr_classification.value == 3"
                            class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Name of Database</span>
                            <v-select :options="infoDbaseOptions" v-model="frmResReq.rr_database" :disabled="isDisabled"
                                class="my-1 block border-gray-400 w-full rounded-md" id="rr_database" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'rr_database')"
                                >
                            </v-select>
                            <p v-if="errors.rr_database" class="text-red-500 text-sm text-error">{{
                                errors.rr_database[0] }}</p>
                        </div> -->
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Name of IS/Database/ICT Project</span>
                            <TextInput id="res_ict_ongoing" type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none" required
                                v-model="frmResReq.res_ict_ongoing" @input="clearError('res_ict_ongoing')" :disabled="isDisabled"/>
                            <p v-if="errors.res_ict_ongoing" class="text-red-500 text-sm text-error">{{
                                errors.res_ict_ongoing[0] }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">ICT Item</span>
                            <p class="text-xs text-gray-500 mb-2">Indicate the ICT item to be dsiplayed.</p>
                            <v-select :options="ictOptions" v-model="frmResReq.rr_ict_item" :disabled="isDisabled"
                                class="my-1 block border-gray-400 w-full rounded-md" id="rr_ict_item" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'rr_ict_item')"
                                >
                            </v-select>
                            <p v-if="errors.rr_ict_item" class="text-red-500 text-sm text-error">{{
                                errors.rr_ict_item[0] }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Allotment Class</span>
                            <p class="text-xs text-gray-500 mb-2">Classify the item into Allotment Class</p>
                            <select name="rr_allot_class" id="rr_allot_class" :disabled="isDisabled"
                                    class="my-1 block w-72 border-gray-400 w-full rounded-md"
                                    v-model="frmResReq.rr_allot_class">
                                    <option value="1">
                                        Capital Outlay
                                    </option>
                                    <option value="2">
                                        Maintenance and Other Operating Expenses
                                    </option>
                            </select>
                            <p v-if="errors.rr_allot_class" class="text-red-500 text-sm text-error">{{
                                errors.rr_allot_class[0]
                                }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Office</span>
                            <p class="text-xs text-gray-500 mb-2">Indicate the location where the ICT items will be
                                displayed.
                            </p>
                            <v-select v-model="frmResReq.rr_office" :options="officeOptions" :disabled="isDisabled"
                                class="my-1 block border-gray-400 w-full rounded-md" id="rr_office" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'rr_office')"></v-select>
                            <p v-if="errors.rr_office" class="text-red-500 text-sm text-error">{{ errors.rr_office[0] }}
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
                                            <!-- <VueDatePicker text-input v-model="frmModICT.ict_yr_from" year-picker hide-input-icon class="mt-2 my-1 block w-72 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"  -->
                                            <VueDatePicker
                                                :config="datepickerConfig"
                                                text-input
                                                year-picker
                                                hide-input-icon
                                                :year-range="yearRange"
                                                auto-apply
                                                :min-date="minDate"
                                                :max-date="maxDate"
                                                class="my-1 block border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                                                ref="datepicker"
                                                v-model="item.rr_prop_year" @closed="handleDatePicker(index)" >
                                                <!-- ref="datepicker" @closed="checkDateFrom('ict_yr_from','ict_yr_to')"> -->
                                                <template #clear-icon="">
                                                    <font-awesome-icon icon="fa-solid fa-calendar-days"
                                                        class="input-slot-image mt-1" />
                                                </template>
                                            </VueDatePicker>
                                            <p v-if="errors[`units.${index}.rr_prop_year`]"
                                                class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors[`units.${index}.rr_prop_year`][0] }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <TextInput v-model="item.rr_prop_unit"
                                            @input="handleInput($event, item, `units.${index}.rr_prop_unit`, 'rr_prop_unit', 'frm', index)"
                                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white block w-full rounded-md" />
                                        <p v-if="errors[`units.${index}.rr_prop_unit`]"
                                            class="text-red-500 text-sm mt-1 text-error">
                                            {{ errors[`units.${index}.rr_prop_unit`][0] }}
                                        </p>
                                    </div>
                                    <div class="flex-1">
                                        <TextInput v-model="item.rr_prop_cost"
                                            class="focus:outline-none focus:ring-0 border-0 border-gray-300 square-md shadow-none  bg-white w-full block rounded-md"
                                            placeholder="Amount in Peso (₱)"
                                            @input="handleInput($event, item, `units.${index}.rr_prop_cost`, 'rr_prop_cost', 'frm')"
                                            readonly />
                                        <!-- @blur="formatAmount(item, 'rr_prop_cost')" -->
                                        <p v-if="errors[`units.${index}.rr_prop_cost`]"
                                            class="text-red-500 text-sm mt-1 text-error">
                                            {{ errors[`units.${index}.rr_prop_cost`][0] }} </p>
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
                                <p v-if="errors.ict_exist" class="text-red-500 text-sm text-error">{{
                                errors.ict_exist[0] }}
                            </p>
                            </div>
                            <div class="footer-end">
                                <div class="mt-8  flex flex-row justify-end">
                                    <div v-show="!editMode">
                                        <SecondaryButton class="border-btn text-base mr-2 never-disable" @click="closeModal()">Cancel
                                        </SecondaryButton>
                                        <PrimaryButton type="button" class="bg-sidebar text-base"
                                            @click="saveResourceRequirements" v-show="!editMode" >
                                            Save
                                        </PrimaryButton>
                                    </div>
                                    <div class="flex flex-row gap-1" v-show="editMode">
                                        <SecondaryButton class="border-btn text-base" @click="delResReq()" >
                                            Delete
                                        </SecondaryButton>
                                        <PrimaryButton type="button" class="bg-sidebar text-base"
                                            @click="saveResourceRequirements">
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
/* Remove border from the v-select combobox dropdown */
#vs1__combobox,
.custom-v-select .vs__dropdown-toggle {
    border: none !important;
}

/* Remove the border from the selected options container */
.custom-v-select .vs__selected-options {
    border: none !important;
}

/* Optionally, remove the border of the search input */
.custom-v-select .vs__search {
    border: none !important;
}

/* Remove the border from the dropdown list */
.custom-v-select .vs__listbox {
    border: none !important;
}
</style>
<script>
import disableMixin from "../mixin/disableFormMixin.js";
import { reactive, ref, inject } from "vue";
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import TextInput from "../TextInput.vue";
import TextEditor from "../TextEditor.vue";
import FileUpload from "../FileUpload.vue";
import axios from "axios";
import Swal from "sweetalert2";
import Modal from "../Modal.vue";
import VueSelect from "vue-select";
import VueDatePicker from '@vuepic/vue-datepicker';
import positionsData from '../../getPositions.json';

import '@vuepic/vue-datepicker/dist/main.css'

import { mapGetters, mapState, mapActions } from 'vuex';
import { EditingController, FileLoader } from "ckeditor5";

import { toRaw } from 'vue';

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
        VueDatePicker,
    },
    mixins: [disableMixin],
    props: ["data", "errors", "title"],
    data() {
        return {
            //get list of positions
            listPositions: [],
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

            rr_category: 1,

            frmResReq: {
                rr_id: 0,
                rr_ict_item: null,
                rr_allot_class: null,
                rr_office: null,
                res_ict_ongoing: null,
            },

            currentYear: new Date().getFullYear(),
            resources: [],
            initial_resources: [],
            res_years: 1,
            res_years_val: [],
            resources_units: [],
            res_co_total: [],
            res_mooe_total: [],
            res_grand_total: [],
            ict_start_year: null,
            ict_end_year: null,
            year: null,
            minDate: new Date().getFullYear().toString(),
            maxDate: null,
            ict_item_name: "",
            ict_item_cost: 0,
            officeOptions: [],
            ictOptions: [],
            itemCategories: [],
            ongoingProjOptions: [],
            infoSysOptions: [],
            infoDbaseOptions: [],
            allotmentOptions: [
                { value: 1, label: 'Capital Outlay' },
                { value: 2, label: 'Maintenance and Other Operating Expenses' }
            ],
            classificationOptions: [
                { value: 1, label: 'Ongoing ICT Project' },
                { value: 2, label: 'Operational Information System' },
                { value: 3, label: 'Operational Database' }
            ],
            units: reactive([{ rr_year: "", rr_unit: "", rr_prop_unit_cost: "", rr_cost: "" }]),
            totalCost: 0,
            year: 0,
            errors: {},
            errors_pos: {},

            isOpen_add_op: false,
            isOpen_add_cc: false,
            editMode: false,

            //uploaded files
            ssp_id: 0,
            file_existing_ictos: null,
            existing_ict_org_struct_upload: '',
            file_proposed_ictos: null,
            proposed_ict_org_struct_upload: '',
            file_placement_ictos: null,
            placement_ict_org_struct_upload: '',
            //selected calendar year
            startCY: null,
            endCY: null,
            //search
            searchQuery: null,
            searchExpanded: false,

            //selected agency for admin account
            initialAgencyID: 0,
            isLoading: false,
            checker: true,
            enable_autosave: true,
            autosave: {}, //Successfully saved draft as of current date & time
            autosave_loading: {}, //Saving label
            //Initial Values for auto save comparison later on
            initialField: {
                existing_ict_org_struct_upload: "",
                proposed_ict_org_struct_upload: "",
                placement_ict_org_struct_upload: ""
            },
            //existing values for positions
            exist_permanent_pos: reactive([{ prmnt_pos_id: "", prmnt_pos_desc: "", prmnt_pos_sg: "", prmnt_pos_personnel: "" }]),
            exist_contractual_pos: reactive([{ cos_pos_id: "", cos_pos_desc: "", cos_pos_sg: "", cos_pos_personnel: "" }]),
            prop_permanent_pos: reactive([{ prmnt_pos_id2: "", prmnt_pos_desc2: "", prmnt_pos_sg2: "", prmnt_pos_personnel2: "" }]),
            prop_contractual_pos: reactive([{ cos_pos_id2: "", cos_pos_desc2: "", cos_pos_sg2: "", cos_pos_personnel2: "" }]),
             //Initial Values for auto save comparison later on
            initial_exist_permanent_pos: reactive([{ prmnt_pos_id: "", prmnt_pos_desc: "", prmnt_pos_sg: "", prmnt_pos_personnel: "" }]),
            initial_exist_contractual_pos: reactive([{ cos_pos_id: "", cos_pos_desc: "", cos_pos_sg: "", cos_pos_personnel: "" }]),
            initial_prop_permanent_pos: reactive([{ prmnt_pos_id2: "", prmnt_pos_desc2: "", prmnt_pos_sg2: "", prmnt_pos_personnel2: "" }]),
            initial_prop_contractual_pos: reactive([{ cos_pos_id2: "", cos_pos_desc2: "", cos_pos_sg2: "", cos_pos_personnel2: "" }]),
            //Total positions
            totalExistingPermanent: 0,
            totalExistingContractual: 0,
            totalPropPermanent: 0,
            totalPropContractual: 0,
            filterByAllotmentClass: 0,
            filterByItemCategory: 0,

            statusStage:'',
            revisionsCopy : [],
            selectedVer: 0,
        };
    },
    computed: {
        //listen to year changes from the side menu
        ...mapGetters('year', ['startYear', 'endYear']),
        ...mapGetters('agency', ['agencyID']),
        ...mapState('sel_version', ['selectedVersion']),
        ...mapState("revision_data", ["latRevNo"]),
        // listen to changes in revision data and revision number
        ...mapGetters('revision_data', ['allRevisions','revisions', 'isspStatus']),
        ...mapGetters('category_data', ['latResReqCategory']),
    },
    // created(){
        // this.selVersion = localStorage.getItem("versionNo");
    // },
    mounted() {
        //Get selected calendar year
        this.getSelCY();
        //Get selected calendar year if has selected value initially
        this.getSelAgency();

        //Resource Requirements
        this.fetchOfficeOptions();
        this.fetchIctOptions();
        this.fetchItemCategories();
        this.getResourceRequirements(this.rr_category);
        this.fetchOngoingICTProjOptions();
        this.fetchInfoSysOptions();
        this.fetchDatabaseOptions();
        this.getPositions();
        this.statusStage = this.isspStatus;
    },
    methods: {
        ...mapActions("category_data", ["storeLatestResReqCategory"]),
        //TODO:: adjust table display based on selected project type
        handleRevisionsUpdate(newRevisions) {

            if (newRevisions && typeof newRevisions === "object") {
                const firstKey = Object.keys(newRevisions)[0];
                const revisionsArray = newRevisions[firstKey]; // Get the corresponding array

                // Filter resources based on res_id
                if (this.resources) {
                    // Create a deep copy of initial_resources
                    this.resources = JSON.parse(JSON.stringify(this.initial_resources));
                    
                    this.res_years_val = [];
                    this.res_years = 1;
                    this.res_co_total = {};
                    this.res_mooe_total = {};
                    this.res_grand_total = {};

                    if (this.rr_category == 1) {
                        
                        // Loop through each category (e.g., "A. CO", "B. MOOE")
                        Object.entries(this.resources).forEach(([category, subCategories]) => {
                            // Initialize the category if not already initialized
                            let categoryTotalsByYear = {};
                            // Iterate over each subcategory
                            Object.entries(subCategories).forEach(([subCategory, items]) => {
                                // Iterate over each item in the subcategory
                                Object.entries(items).forEach(([item, office]) => {
                                    // Filter items based on res_id and revision number
                                    items[item] = office.filter(row => {
                                        // Check if item exists in revisions with correct revision number
                                        return this.revisionsCopy.some(revision => 
                                            revision.log_mod_id == row.res_id && 
                                            revision.log_action.includes('Added Resource') && 
                                            revision.log_ssp_revision <= this.selectedVer
                                        );
                                    });

                                    // Process the filtered items
                                    items[item].forEach((row, index) => {
                                        this.res_years = (parseInt(row.end) - parseInt(row.start)) + 1;
                                        const years1 = row.years.map(yearObj => yearObj.year);
                                        this.res_years_val = [...new Set([...this.res_years_val, ...years1])];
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
                    } else {
                        Object.entries(this.resources).forEach(([main, categories]) => {
                            Object.entries(categories).forEach(([category, subCategories]) => {
                                // Initialize the category if not already initialized
                                let categoryTotalsByYear = {};
                                Object.entries(subCategories).forEach(([subCategory, items]) => {
                                    Object.entries(items).forEach(([item, office]) => {
                                        // Filter items based on res_id and revision number
                                        items[item] = office.filter(row => {
                                        return this.revisionsCopy.some(revision => 
                                            revision.log_mod_id == row.res_id && 
                                            revision.log_action.includes('Added Resource') && 
                                            revision.log_ssp_revision <= this.selectedVer
                                        );
                                        });

                                        // Process the filtered items
                                        items[item].forEach((row, index) => {
                                            this.res_years = (parseInt(row.end) - parseInt(row.start)) + 1;
                                            const years2 = row.years.map(yearObj => yearObj.year);
                                            this.res_years_val = [...new Set([...this.res_years_val, ...years2])];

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
                        });
                    }
                }

                const fieldMappings = {
                    "agn_ict_orgchart": "existing_ict_org_struct_upload",
                    "ssp_ict_orgchart": "proposed_ict_org_struct_upload",
                    "ssp_ict_orgplcmnt": "placement_ict_org_struct_upload",
                };

                revisionsArray.forEach(revision => {
                    // Directly get the corresponding field
                    const targetField = fieldMappings[revision.log_mod_field];

                    if (targetField) { // Ensure mapping exists

                        // display human resources data
                        if(targetField == 'existing_ict_org_struct_upload'){
                            this.$refs.img_file1.displayImage(revision.log_new_value);
                        }

                        if(targetField == 'proposed_ict_org_struct_upload'){
                            this.$refs.img_file2.displayImage(revision.log_new_value);
                        }

                        if(targetField == 'placement_ict_org_struct_upload'){
                            this.$refs.img_file3.displayImage(revision.log_new_value);
                        }

                    }
                });

                // display existing permanent
                const filteredData = this.initial_exist_permanent_pos.filter(item =>
                    this.revisionsCopy.some(revision => revision.log_mod_id == item.prmnt_pos_id && revision.log_action.includes('Added Existing Permanent') && revision.log_ssp_revision <= this.selectedVer)
                );

                const rawData =  JSON.parse(JSON.stringify(toRaw(filteredData)));

                rawData.forEach((item) => {
                    let revisionArrPos = this.revisionsCopy.find((revision) => revision.log_mod_id == item.prmnt_pos_id && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'org_position');
                    let revisionArrSal = this.revisionsCopy.find((revision) => revision.log_mod_id == item.prmnt_pos_id && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'org_sg');
                    let revisionArrPer = this.revisionsCopy.find((revision) => revision.log_mod_id == item.prmnt_pos_id && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'org_no_personnel');

                    if (revisionArrPos) {
                        item.prmnt_pos_desc = revisionArrPos.log_new_value; // Update org position
                    }

                    if (revisionArrSal) {
                        item.prmnt_pos_sg = revisionArrSal.log_new_value; // Update org sg
                    }

                    if (revisionArrPer) {
                        item.prmnt_pos_personnel = revisionArrPer.log_new_value; // Update no. of personnel
                    }
                });

                this.exist_permanent_pos = rawData;
                this.totalExistingPermanent = this.calculateTotal(this.exist_permanent_pos, 'prmnt_pos_personnel');

                // display existing contractual
                const filteredData2 = this.initial_exist_contractual_pos.filter(item =>
                    this.revisionsCopy.some(revision => revision.log_mod_id == item.cos_pos_id && revision.log_action.includes('Added Existing Contractual') && revision.log_ssp_revision <= this.selectedVer)
                );

                const rawData2 =  JSON.parse(JSON.stringify(toRaw(filteredData2)));

                rawData2.forEach((item) => {
                    let revisionArrPos = this.revisionsCopy.find((revision) => revision.log_mod_id == item.cos_pos_id && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'org_position');
                    let revisionArrSal = this.revisionsCopy.find((revision) => revision.log_mod_id == item.cos_pos_id && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'org_sg');
                    let revisionArrPer = this.revisionsCopy.find((revision) => revision.log_mod_id == item.cos_pos_id && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'org_no_personnel');

                    if (revisionArrPos) {
                        item.cos_pos_desc = revisionArrPos.log_new_value; // Update amount
                    }

                    if (revisionArrSal) {
                        item.cos_pos_sg = revisionArrSal.log_new_value; // Update amount
                    }

                    if (revisionArrPer) {
                        item.cos_pos_personnel = revisionArrPer.log_new_value; // Update amount
                    }
                });

                this.exist_contractual_pos = rawData2;
                this.totalExistingContractual = this.calculateTotal(this.exist_contractual_pos, 'cos_pos_personnel');

                // display proposed permnanet
                const filteredData3 = this.initial_prop_permanent_pos.filter(item =>
                    this.revisionsCopy.some(revision => revision.log_mod_id == item.prmnt_pos_id2 && revision.log_action.includes('Added Proposed Permanent') && revision.log_ssp_revision <= this.selectedVer)
                );

                const rawData3 =  JSON.parse(JSON.stringify(toRaw(filteredData3)));

                rawData3.forEach((item) => {
                    let revisionArrPos = this.revisionsCopy.find((revision) => revision.log_mod_id == item.prmnt_pos_id2 && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'org_position');
                    let revisionArrSal = this.revisionsCopy.find((revision) => revision.log_mod_id == item.prmnt_pos_id2 && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'org_sg');
                    let revisionArrPer = this.revisionsCopy.find((revision) => revision.log_mod_id == item.prmnt_pos_id2 && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'org_no_personnel');

                    if (revisionArrPos) {
                        item.prmnt_pos_desc2 = revisionArrPos.log_new_value; // Update amount
                    }

                    if (revisionArrSal) {
                        item.prmnt_pos_sg2 = revisionArrSal.log_new_value; // Update amount
                    }

                    if (revisionArrPer) {
                        item.prmnt_pos_personnel2 = revisionArrPer.log_new_value; // Update amount
                    }
                });

                this.prop_permanent_pos = rawData3;
                this.totalPropPermanent = this.calculateTotal(this.prop_permanent_pos, 'prmnt_pos_personnel2');

                const filteredData4 = this.initial_prop_contractual_pos.filter(item =>
                    this.revisionsCopy.some(revision => revision.log_mod_id == item.cos_pos_id2 && revision.log_action.includes('Added Proposed Contractual') && revision.log_ssp_revision <= this.selectedVer)
                );

                const rawData4 =  JSON.parse(JSON.stringify(toRaw(filteredData4)));

                rawData4.forEach((item) => {
                    let revisionArrPos = this.revisionsCopy.find((revision) => revision.log_mod_id == item.cos_pos_id2 && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'org_position');
                    let revisionArrSal = this.revisionsCopy.find((revision) => revision.log_mod_id == item.cos_pos_id2 && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'org_sg');
                    let revisionArrPer = this.revisionsCopy.find((revision) => revision.log_mod_id == item.cos_pos_id2 && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'org_no_personnel');

                    if (revisionArrPos) {
                        item.cos_pos_desc2 = revisionArrPos.log_new_value; // Update amount
                    }

                    if (revisionArrSal) {
                        item.cos_pos_sg2 = revisionArrSal.log_new_value; // Update amount
                    }

                    if (revisionArrPer) {
                        item.cos_pos_personnel2 = revisionArrPer.log_new_value; // Update amount
                    }
                });

                this.prop_contractual_pos = filteredData4;
                this.totalPropContractual = this.calculateTotal(this.prop_contractual_pos, 'cos_pos_personnel2');
            } else {
                console.error("newRevisions is null or undefined!", newRevisions);
            }
        },
        getCSRFToken(){
            return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        },
        getPositions(){
            this.listPositions = positionsData.map(position => ({
                label: position.positionDesc,  // Use positionDesc as the label
                value: position.positionDesc,  // Use positionDesc as the value (you can change this to another property if needed)
            }));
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
        //function to be call if year changes
        async checkYears() {
            console.log('checkYears triggered')
            await this.getResourceRequirements(this.rr_category);
            this.errors = {};
        },
        //function to be call if agency changes
        async checkAgency() {
            await this.getResourceRequirements(this.rr_category);
            this.errors = {};
        },
        filterTable() {
            this.getResourceRequirements(this.rr_category);
        },
        toggleSearch() {
            if(this.searchQuery != null){
                this.searchQuery = null;
                this.getResourceRequirements(this.rr_category);
            }
            if(this.filterByAllotmentClass > 0 || this.filterByItemCategory > 0){
                this.getResourceRequirements(this.rr_category);
            }
            this.searchExpanded = !this.searchExpanded;

            setTimeout(() => {
                    this.$refs.inputElement.focus();
            }, 100);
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
        handleSelectChange: function (value, id) {
            if (typeof value === 'object' && value !== null) {
                this.errors[id] = [''];
                if (id == "rr_ict_item") {
                    this.ict_item_name = value.label;
                    this.getItemCost(value.value);
                }
            } else {
                this.errors[id] = ['This field is required.'];
            }
        },
        handleSelectChangePosDesc: function (value, module, field, err, id, index) {
            if (value !== null && value !== 'null' && value !== '') {
                this.errors_pos[err] = [''];
                this[err] = value;
                this.checkAndSaveDraft(module, field, err, id, index);
                //console.log(this[err]);
            }else{
                this.errors_pos[err] = ['This field is required.'];
            }
        },
        openModal: function () {
            this.units.splice(0); // Clear existing data
            this.units = reactive([{ rr_prop_year: this.currentYear, rr_prop_unit: "", rr_prop_unit_cost: "", rr_prop_cost: this.formatCurrency(0) }]);

            if (this.rr_category == 1) {
                this.isOpen_add_op = true;
            } else {
                this.isOpen_add_cc = true;
            }
        },
        addRowUnit: function (index) {
            if(this.units[index].rr_prop_unit && parseInt(this.units[index].rr_prop_cost.replace(/[₱,]/g, '')) > 0){
                if (this.ict_item_cost > 0) {
                    const percentagePerYear = 0.2;
                    let cost = parseFloat(this.ict_item_cost);
                    // Calculate the new cost with 20% increment
                    const newCost = cost + (cost * percentagePerYear);
                    // Store the result as a number, formatted to two decimal places
                    this.ict_item_cost = parseFloat(newCost);
                    this.totalCost += parseFloat(this.ict_item_cost);
                }

                this.currentYear++;
                this.units.push({ rr_prop_year: this.currentYear, rr_prop_unit: "", rr_prop_unit_cost: this.ict_item_cost, rr_prop_cost: this.formatCurrency(this.ict_item_cost) });
            }else{
                this.errors[`units.${index}.rr_prop_unit`] = ['This field is required.'];
                if(this.frmResReq.rr_ict_item){
                    this.errors[`rr_ict_item`] = [''];
                }else{
                    this.errors[`rr_ict_item`] = ['This field is required.'];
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
                            this.errors[`units.${index}.rr_prop_year`] = [''];
                        });
                    }
                });
            }
        },
        closeModal: function () {
            if (this.rr_category == 1) {
                this.isOpen_add_op = false;
            } else {
                this.isOpen_add_cc = false;
            }
            this.getResourceRequirements(this.rr_category);
            this.editMode = false;
            this.currentYear = new Date().getFullYear();
            this.units.splice(0); // Clear existing data
            this.units = reactive([{ rr_prop_year: this.currentYear, rr_prop_unit: "", rr_prop_unit_cost: "", rr_prop_cost: this.formatCurrency(0) }]);
            this.frmResReq.rr_ict_item = null;
            this.frmResReq.rr_allot_class = null;
            this.frmResReq.rr_office = null;
            this.frmResReq.res_ict_ongoing = null;
            this.frmResReq.rr_id = null;
            this.ict_item_cost = 0;
            this.totalCost = 0;
            this.errors = [];
        },
        //call autosave data per field
        checkAndSaveDraft1(field) {


            if(this.statusStage == 2 || this.statusStage == 5){
                return;
            }

            // Check if the value has changed
            let newValue;
            newValue = this.file_existing_ictos;

            this.enable_autosave = !!this.file_existing_ictos;
            this.errors.file_existing_ictos = [""];

            if (newValue !== this.initialField[field]) {
                // If the value has changed, save the draft
                this.saveAsDraft('ict_chart', field, newValue);
            }else{
                this.enable_autosave = false;
                // this.autosave_loading = { ...this.autosave_loading, [field] : ''};
                // this.autosave = { ...this.autosave, [field] : ''};
            }
        },
        checkAndSaveDraft2(field) {


            if(this.statusStage == 2 || this.statusStage == 5){
                return;
            }

            // Check if the value has changed
            let newValue;
            newValue = this.file_proposed_ictos;

            this.enable_autosave = !!this.file_proposed_ictos;
            this.errors.file_proposed_ictos = [""];

            if (newValue !== this.initialField[field]) {
                // If the value has changed, save the draft
                this.saveAsDraft('ict_chart', field, newValue);
            }else{
                this.enable_autosave = false;
                // this.autosave_loading = { ...this.autosave_loading, [field] : ''};
                // this.autosave = { ...this.autosave, [field] : ''};
            }
        },
        checkAndSaveDraft3(field) {


            if(this.statusStage == 2 || this.statusStage == 5){
                return;
            }

            // Check if the value has changed
            let newValue;
            newValue = this.file_placement_ictos;

            this.enable_autosave = !!this.file_placement_ictos;
            this.errors.file_placement_ictos = [""];

            if (newValue !== this.initialField[field]) {
                // If the value has changed, save the draft
                this.saveAsDraft('ict_chart', field, newValue);
            }else{
                this.enable_autosave = false;
                // this.autosave_loading = { ...this.autosave_loading, [field] : ''};
                // this.autosave = { ...this.autosave, [field] : ''};
            }
        },
        async saveAsDraft(module, field, updatedValue, id, fieldIndex) {
        // console.log("🚀 ~ saveAsDraft ~ module, field, updatedValue, id, fieldIndex:", module, field, updatedValue, id, fieldIndex)


            let autosave_field = field;

            if(module == 'ict_chart'){
                if(autosave_field == 'existing_ict_org_struct_upload'){
                autosave_field = 'existing';
                }else if(autosave_field == 'proposed_ict_org_struct_upload'){
                    autosave_field = 'proposed';
                }else{
                    autosave_field = 'placement';
                }
            }else{
                if(module == 'exist_prmnt' || module == 'exist_cos'){
                    autosave_field = 'existing';
                }else if(module == 'prop_prmnt' || module == 'prop_cos'){
                    autosave_field = 'proposed';
                }else{
                    autosave_field = 'placement';
                }
            }

            // display saving label
            if(this.enable_autosave){
                this.autosave_loading = { ...this.autosave_loading, [autosave_field] : 'Saving...'};
                this.autosave = { ...this.autosave, [autosave_field] : ''};
            }

            let agencyID = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
            let rowID = (id > 0) ? id : 0; // for updating permanent/contractual salary grade and no of personnel
            const startYear = (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY  : new Date().getFullYear();
            const endYear = (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY  : new Date().getFullYear();
            const formData = new FormData();
            // Prepare the form data
            formData.append('agencyID', agencyID);
            formData.append('sspID', this.ssp_id);
            formData.append('field', field);
            formData.append('module', module);
            formData.append('startYear', startYear);
            formData.append('endYear', endYear);
            formData.append('rowID', rowID);


            // Append the correct field data based on the field being saved
            function appendFormDataForModule(formData, moduleName, dataArray, checkVal) {

                dataArray.forEach((positionItem, index) => {
                    // Check for duplicates: Ensure prmnt_pos_desc is unique
                const duplicatePosition = dataArray.some((item, idx) => {
                    return item[checkVal] === dataArray[index][checkVal] && idx !== index;
                });

                if (duplicatePosition) {
                    // If there is a duplicate, show an error message
                    this.errors_pos[`${moduleName}[${index}][${key}]`] = ['This position has already been selected.'];
                    return; // Don't add a new row
                }
                    for (const key in positionItem) {
                        if (positionItem.hasOwnProperty(key)) {
                            formData.append(`${moduleName}[${index}][${key}]`, positionItem[key]);
                        }// console.log(positionItem[key].value);
                    }
                });
            }

            if (module === 'exist_prmnt') {
                rowID == 0
                    ?  appendFormDataForModule(formData, 'exist_permanent_pos', this.exist_permanent_pos, 'prmnt_pos_desc')
                    : formData.append('updatedValue', this.exist_permanent_pos[fieldIndex][field]);

            } else if (module === 'exist_cos') {
                rowID == 0
                    ?  appendFormDataForModule(formData, 'exist_contractual_pos', this.exist_contractual_pos, 'cos_pos_desc')
                    : formData.append('updatedValue', this.exist_contractual_pos[fieldIndex][field]);
            } else if (module === 'prop_prmnt') {
                rowID == 0
                    ?  appendFormDataForModule(formData, 'prop_permanent_pos', this.prop_permanent_pos, 'prmnt_pos_desc2')
                    : formData.append('updatedValue', this.prop_permanent_pos[fieldIndex][field]);
            } else if (module === 'prop_cos') {
                rowID == 0
                    ?  appendFormDataForModule(formData, 'prop_contractual_pos', this.prop_contractual_pos, 'cos_pos_desc2')
                    : formData.append('updatedValue', this.prop_contractual_pos[fieldIndex][field]);
            } else {
                updatedValue = updatedValue === undefined || updatedValue === null || updatedValue === '' ? '' : updatedValue;
                formData.append(field, updatedValue);
            }

            try {
                // Make the API request to save the draft
                const response = await axios.post('/save-as-draft-res-req', formData, {
                    headers: {
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    }
                });

                console.log(response);

// Replace just the contractual sections in your existing try-catch block:

// Handle autosave success
let output = response.data['updatedField'];
this.ssp_id = response.data['sspID'];

// Update the initialField with the new value only after saving
if (output) {
    this.enable_autosave = true;
    if(module === 'exist_prmnt') {
        this.initial_exist_permanent_pos = JSON.parse(JSON.stringify(this.exist_permanent_pos));
        if(response.data['addedRowID']){
            this.exist_permanent_pos[fieldIndex].prmnt_pos_id = response.data['addedRowID'];
        }
    }
    else if(module === 'exist_cos'){
        // ✅ FIXED: Better handling for existing contractual positions
        if(response.data['addedRowID']) {
            // Find the row without an ID and assign the new ID
            const rowIndex = this.exist_contractual_pos.findIndex(item => 
                !item.cos_pos_id || item.cos_pos_id === '' || item.cos_pos_id === null
            );
            if (rowIndex !== -1) {
                this.exist_contractual_pos[rowIndex].cos_pos_id = response.data['addedRowID'];
                console.log('Set cos_pos_id for existing contractual position:', response.data['addedRowID']);
            }
        }
        this.initial_exist_contractual_pos = JSON.parse(JSON.stringify(this.exist_contractual_pos));
    }
    else if(module === 'prop_prmnt'){
        this.initial_prop_permanent_pos = JSON.parse(JSON.stringify(this.prop_permanent_pos));
        if(response.data['addedRowID']){
            this.prop_permanent_pos[fieldIndex].prmnt_pos_id2 = response.data['addedRowID'];
        }
    }
    else if(module === 'prop_cos'){
        // ✅ FIXED: Better handling for proposed contractual positions
        if(response.data['addedRowID']) {
            // Find the row without an ID and assign the new ID
            const rowIndex = this.prop_contractual_pos.findIndex(item => 
                !item.cos_pos_id2 || item.cos_pos_id2 === '' || item.cos_pos_id2 === null
            );
            if (rowIndex !== -1) {
                this.prop_contractual_pos[rowIndex].cos_pos_id2 = response.data['addedRowID'];
                console.log('Set cos_pos_id2 for proposed contractual position:', response.data['addedRowID']);
            }
        }
        this.initial_prop_contractual_pos = JSON.parse(JSON.stringify(this.prop_contractual_pos));
    }
    else{
        this.initialField[field] = updatedValue; // Update the initial value after save
    }
}

                if(this.enable_autosave){
                    this.handleAutoSave(autosave_field);
                }

            } catch (error) {
                console.error('Error saving draft:', error);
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
        addRowPermanent:function (index, type) {
            if(type == 'existing_permanent'){
                if(this.exist_permanent_pos[index].prmnt_pos_desc && this.exist_permanent_pos[index].prmnt_pos_sg && this.exist_permanent_pos[index].prmnt_pos_personnel){
                    // Check for duplicates: Ensure prmnt_pos_desc is unique
                    const duplicatePosition = this.exist_permanent_pos.some((item, idx) => {
                        return item.prmnt_pos_desc === this.exist_permanent_pos[index].prmnt_pos_desc && idx !== index;
                    });

                    if (duplicatePosition) {
                        // If there is a duplicate, show an error message
                        this.errors_pos[`exist_permanent_pos.${index}.prmnt_pos_desc`] = ['This position has already been selected.'];
                        return; // Don't add a new row
                    }
                    // No duplicates, push a new empty row
                    // Push a new empty row to the exist_permanent_pos array
                    this.exist_permanent_pos.push({
                        prmnt_pos_id: '',
                        prmnt_pos_desc: '',
                        prmnt_pos_sg: '',
                        prmnt_pos_personnel: ''
                    });
                }else{
                    if(this.exist_permanent_pos[index].prmnt_pos_desc == ''){
                        this.errors_pos[`exist_permanent_pos.${index}.prmnt_pos_desc`] = ['This field is required.'];
                    }
                    if(this.exist_permanent_pos[index].prmnt_pos_sg == ''){
                        this.errors_pos[`exist_permanent_pos.${index}.prmnt_pos_sg`] = ['This field is required.'];
                    }
                    if(this.exist_permanent_pos[index].prmnt_pos_personnel == ''){
                        this.errors_pos[`exist_permanent_pos.${index}.prmnt_pos_personnel`] = ['This field is required.'];
                    }
                }
            }else{
                if(this.prop_permanent_pos[index].prmnt_pos_desc2 && this.prop_permanent_pos[index].prmnt_pos_sg2 && this.prop_permanent_pos[index].prmnt_pos_personnel2){
                    // Check for duplicates: Ensure prmnt_pos_desc is unique
                    const duplicatePosition = this.prop_permanent_pos.some((item, idx) => {
                        return item.prmnt_pos_desc2 === this.prop_permanent_pos[index].prmnt_pos_desc2 && idx !== index;
                    });

                    if (duplicatePosition) {
                        // If there is a duplicate, show an error message
                        this.errors_pos[`prop_permanent_pos.${index}.prmnt_pos_desc2`] = ['This position has already been selected.'];
                        return; // Don't add a new row
                    }
                    // Push a new empty row to the prop_permanent_pos array
                    this.prop_permanent_pos.push({
                        prmnt_pos_id2: '',
                        prmnt_pos_desc2: '',
                        prmnt_pos_sg2: '',
                        prmnt_pos_personnel2: ''
                    });
                }else{
                    if(this.prop_permanent_pos[index].prmnt_pos_desc2 == ''){
                        this.errors_pos[`prop_permanent_pos.${index}.prmnt_pos_desc2`] = ['This field is required.'];
                    }
                    if(this.prop_permanent_pos[index].prmnt_pos_sg2 == ''){
                        this.errors_pos[`prop_permanent_pos.${index}.prmnt_pos_sg2`] = ['This field is required.'];
                    }
                    if(this.prop_permanent_pos[index].prmnt_pos_personnel2 == ''){
                        this.errors_pos[`prop_permanent_pos.${index}.prmnt_pos_personnel2`] = ['This field is required.'];
                    }
                }
            }
        },
        addRowContractual:function (index, type) {
            if(type == 'existing_contractual'){
                if(this.exist_contractual_pos[index].cos_pos_desc && this.exist_contractual_pos[index].cos_pos_sg && this.exist_contractual_pos[index].cos_pos_personnel){
                    // Check for duplicates: Ensure prmnt_pos_desc is unique
                    const duplicatePosition = this.exist_contractual_pos.some((item, idx) => {
                        return item.cos_pos_desc === this.exist_contractual_pos[index].cos_pos_desc && idx !== index;
                    });

                    if (duplicatePosition) {
                        // If there is a duplicate, show an error message
                        this.errors_pos[`exist_contractual_pos.${index}.cos_pos_desc`] = ['This position has already been selected.'];
                        return; // Don't add a new row
                    }
                    // Push a new empty row to the exist_contractual_pos array
                    this.exist_contractual_pos.push({
                        cos_pos_id: '',
                        cos_pos_desc: '',
                        cos_pos_sg: '',
                        cos_pos_personnel: ''
                    });
                }else{
                    if(this.exist_contractual_pos[index].cos_pos_desc == ''){
                        this.errors_pos[`exist_contractual_pos.${index}.cos_pos_desc`] = ['This field is required.'];
                    }
                    if(this.exist_contractual_pos[index].cos_pos_sg == ''){
                        this.errors_pos[`exist_contractual_pos.${index}.cos_pos_sg`] = ['This field is required.'];
                    }
                    if(this.exist_contractual_pos[index].cos_pos_personnel == ''){
                        this.errors_pos[`exist_contractual_pos.${index}.cos_pos_personnel`] = ['This field is required.'];
                    }
                }
            }else{
                if(this.prop_contractual_pos[index].cos_pos_desc2 && this.prop_contractual_pos[index].cos_pos_sg2 && this.prop_contractual_pos[index].cos_pos_personnel2){
                    // Check for duplicates: Ensure prmnt_pos_desc is unique
                    const duplicatePosition = this.prop_contractual_pos.some((item, idx) => {
                        return item.cos_pos_desc2 === this.prop_contractual_pos[index].cos_pos_desc2 && idx !== index;
                    });

                    if (duplicatePosition) {
                        // If there is a duplicate, show an error message
                        this.errors_pos[`prop_contractual_pos.${index}.cos_pos_desc2`] = ['This position has already been selected.'];
                        return; // Don't add a new row
                    }
                    // Push a new empty row to the prop_contractual_pos array
                    this.prop_contractual_pos.push({
                        cos_pos_id2: '',
                        cos_pos_desc2: '',
                        cos_pos_sg2: '',
                        cos_pos_personnel2: ''
                    });
                }else{
                    if(this.prop_contractual_pos[index].cos_pos_desc2 == ''){
                        this.errors_pos[`prop_contractual_pos.${index}.cos_pos_desc2`] = ['This field is required.'];
                    }
                    if(this.prop_contractual_pos[index].cos_pos_sg2 == ''){
                        this.errors_pos[`prop_contractual_pos.${index}.cos_pos_sg2`] = ['This field is required.'];
                    }
                    if(this.prop_contractual_pos[index].cos_pos_personnel2 == ''){
                        this.errors_pos[`prop_contractual_pos.${index}.cos_pos_personnel2`] = ['This field is required.'];
                    }
                }
            }
        },
        // Method to remove a row from Permanent Positions
        removeRowPosition(index, pos_id, type) {
            // Filter out the row by pos_id to remove it
            let msg, countRows = 0;
            if(type == 'existing_permanent') {
                msg = 'Existing Permanent Position';
                countRows = this.exist_permanent_pos.length;
            }else if(type == 'existing_contractual'){
                msg = 'Existing Contractual Position';
                countRows = this.exist_contractual_pos.length;
            }else if(type == 'proposed_permanent'){
                msg = 'Proposed Permanent Position';
                countRows = this.prop_permanent_pos.length;
            }else{
                msg = 'Proposed Contractual Position';
                countRows = this.prop_contractual_pos.length;
            }
            this.deleteRowPosition(index, countRows, type, msg, pos_id);
        },
        deleteRowPosition(index, cntRows, type, msg, pos_id){
            let module = '';
            if (cntRows > 1) {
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
                        axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                        const response = axios.delete('/delete-position/' + pos_id + "/" + msg);
                        Swal.fire({
                            icon: 'success',
                            title: msg + ' deleted successfully.',
                            confirmButtonColor: '#0c6bcb',
                        }).then(() => {
                            if(type == 'existing_permanent') {
                                this.errors_pos[`exist_permanent_pos.${index}.prmnt_pos_desc`] = [''];
                                this.errors_pos[`exist_permanent_pos.${index}.prmnt_pos_sg`] = [''];
                                this.errors_pos[`exist_permanent_pos.${index}.prmnt_pos_personnel`] = [''];
                                this.exist_permanent_pos.splice(index, 1);
                                module = 'exist_prmnt';
                            }else if(type == 'existing_contractual'){
                                this.errors_pos[`exist_contractual_pos.${index}.cos_pos_desc`] = [''];
                                this.errors_pos[`exist_contractual_pos.${index}.cos_pos_sg`] = [''];
                                this.errors_pos[`exist_contractual_pos.${index}.cos_pos_personnel`] = [''];
                                this.exist_contractual_pos.splice(index, 1);
                                module = 'exist_cos';
                            }else if(type == 'proposed_permanent'){
                                this.errors_pos[`prop_permanent_pos.${index}.prmnt_pos_desc2`] = [''];
                                this.errors_pos[`prop_permanent_pos.${index}.prmnt_pos_sg2`] = [''];
                                this.errors_pos[`prop_permanent_pos.${index}.prmnt_pos_personnel2`] = [''];
                                this.prop_permanent_pos.splice(index, 1);
                                module = 'prop_prmnt';
                            }else{
                                this.errors_pos[`prop_contractual_pos.${index}.cos_pos_desc2`] = [''];
                                this.errors_pos[`prop_contractual_pos.${index}.cos_pos_sg2`] = [''];
                                this.errors_pos[`prop_contractual_pos.${index}.cos_pos_personnel2`] = [''];
                                this.prop_contractual_pos.splice(index, 1);
                                module = 'prop_cos';
                            }
                            //save as draft again the changes
                            this.saveAsDraft(module, type, '');
                        });
                    }
                });
            }
        },
        handleDatePicker(index) {
            const value = this.units[index].rr_prop_year;

            //display validations
            for (let i = 0; i < this.units.length; i++) {
                if (i != index && this.units[i].rr_prop_year == value) {
                    this.errors[`units.${index}.rr_prop_year`] = ['Selected Year already exists.'];
                    break;
                } else {
                    if (i != index && this.units[i].rr_prop_year < value) {
                        this.errors[`units.${index}.rr_prop_year`] = ['Selected Year must be earlier than end year.'];
                    } else {
                        this.errors[`units.${index}.rr_prop_year`] = [''];
                    }
                }
            }

            //clear error for selected year that is later than end year
            if ((this.units.length - 1) == index) {
                for (let i = 0; i < this.units.length; i++) {
                    if (this.units[i].rr_prop_year < value) {
                        this.errors[`units.${i}.rr_prop_year`] = [''];
                    }
                }
            }

            //validate if selected year is earlier than previous year
            if (this.units[index - 1].rr_prop_year > value) {
                this.errors[`units.${index}.rr_prop_year`] = ['Selected Year must be later than previous year.']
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

            if (type === 'frm') {
                item[field] = event.target.value; // Ensure v-model binding
                if (field === 'rr_allot_class' || !item[field]) {
                    this.errors[err] = item[field] ? null : ['This field is required.'];
                    this.getItemCost(this.frmResReq.rr_ict_item.value);
                } else {
                    this.errors[err] = isNaN(item[field]) ? ['This field only accepts numeric values.'] : [''];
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
            }else {
                if(field == 'prmnt_pos_sg' || field == 'prmnt_pos_personnel' || field == 'prmnt_pos_sg2' || field == 'prmnt_pos_personnel2' || field == 'cos_pos_sg' || field == 'cos_pos_personnel' || field == 'cos_pos_sg2' || field == 'cos_pos_personnel2'){
                    this.errors_pos[err] = isNaN(item[field]) ? ['This field only accepts numeric values.'] : [''];
                    item[field] = event.target.value.replace(/[^0-9.]/g, '');
                    //Add the inputted value to the total value
                    if(field == 'prmnt_pos_personnel'){
                        this.totalExistingPermanent = this.calculateTotal(this.exist_permanent_pos, 'prmnt_pos_personnel');
                    }
                    if(field == 'prmnt_pos_personnel2'){
                        this.totalPropPermanent = this.calculateTotal(this.prop_permanent_pos, 'prmnt_pos_personnel2');
                    }
                    if(field == 'cos_pos_personnel'){
                        this.totalExistingContractual = this.calculateTotal(this.exist_contractual_pos, 'cos_pos_personnel');
                    }
                    if(field == 'cos_pos_personnel2'){
                        this.totalPropContractual = this.calculateTotal(this.prop_contractual_pos, 'cos_pos_personnel2');
                    }
                }else{
                    this.errors_pos[err] = item[field] ? null : ['This field is required.'];
                }
            }
        },
        calculateTotal(dataArray, property) {
            let total = 0;
            for (let i = 0; i < dataArray.length; i++) {
                let val = dataArray[i][property];

                // Make sure the value is a number and not NaN
                val = isNaN(val) || val === '' ? 0 : parseFloat(val);

                // Add the valid value to the total
                total += val;
            }
            return isNaN(total) ? 0 : total;
        },
        formatAmount(item, field) {
            if (!item[field]) {
                const value = parseFloat(item.replace(/,/g, ''));
                const roundedValue = value.toFixed(2);
                const formattedValue = parseFloat(roundedValue).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                return formattedValue;
            }else {
                const value = parseFloat(item[field].replace(/,/g, ''));
                const roundedValue = value.toFixed(2);
                const formattedValue = parseFloat(roundedValue).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                item[field] = formattedValue;
            }
        },
        async changeRRCategory() {
            this.searchQuery = "";
            this.filterByAllotmentClass = 0;
            this.filterByItemCategory = 0;
            //Save ICT project Category to mapAction
            this.storeLatestResReqCategory({
                latResReqCategory : this.rr_category
            });
            // console.log('Revision No:' + this.latRevNo + ' | Category: ' + this.latResReqCategory);

            await this.getResourceRequirements(this.rr_category);
        },
        // on change event of filter by allotment class
        triggerFilterByClass() {
            this.getResourceRequirements(this.rr_category);
        },
        // on change event of filter by allotment class
        triggerFilterByCategory() {
            this.getResourceRequirements(this.rr_category);
        },
        //Get ICT equipment cost
        async getItemCost(id) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            await axios
                .get("/get-item-cost/" + id)
                .then((res) => {
                    const formattedCost = this.formatCurrency(parseFloat(res.data.itm_cost));
                    this.frmResReq.rr_allot_class = res.data.itm_class;
                    this.totalCost = 0;
                    if (this.units.length > 0) {
                        let percentagePerYear = 0.2;
                        let cost = parseFloat(res.data.itm_cost);
                        let unitCosts = ref([]);
                        let duration = parseInt(this.units[this.units.length - 1].rr_prop_year) - parseInt(this.units[0].rr_prop_year) + 1;
                        let minDate = parseInt(this.units[0].rr_prop_year);

                        // create complete list of year with 20% increment per year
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
        async fetchOngoingICTProjOptions() {
            try {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get("/get-ict-projects/" + this.startCY + "/" + this.endCY + "/0");
                this.ongoingProjOptions = response.data.map(item => ({
                    value: item.prj_id,
                    label: item.prj_name,
                }));
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        },
        async fetchInfoSysOptions() {
            try {
                let agency = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get('/get-sel-is/' + agency);
                this.infoSysOptions = response.data.map(item => ({
                    value: item.sys_id,
                    label: item.sys_name,
                }));
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        },
        async fetchDatabaseOptions() {
            try {
                let agency = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get('/get-sel-dbreq/' + agency);
                this.infoDbaseOptions = response.data.map(item => ({
                    value: item.db_id,
                    label: item.db_name,
                }));
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        },
        // save resource requirements
        async saveResourceRequirements(action = null) {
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
                const agencyID = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
                formData.append('agencyID', agencyID);
                formData.append('action', action);
                formData.append('rr_id', this.frmResReq.rr_id ?? 0);
                // formData.append('rr_proj_id', this.ict_proj_id);
                formData.append('rr_proj_cat', this.rr_category);
                formData.append('rr_item_name', this.ict_item_name);
                formData.append('res_ict_ongoing', this.frmResReq.res_ict_ongoing != null ? this.frmResReq.res_ict_ongoing : '');
                formData.append('startYear',(this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY  : new Date().getFullYear());
                formData.append('endYear', (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY  : new Date().getFullYear());

                if (this.frmResReq.rr_ict_item) {
                    formData.append('rr_ict_item', this.frmResReq.rr_ict_item.value);
                }
                if (this.frmResReq.rr_allot_class) {
                    formData.append('rr_allot_class', this.frmResReq.rr_allot_class);
                }
                if (this.frmResReq.rr_office) {
                    formData.append('rr_office', this.frmResReq.rr_office.value);
                }
                formData.append('ssp_id', this.ssp_id);

                const response = await axios.post('/store-resource-req', formData);
                // console.log(response);
                if (response.data.status === 'validation') {
                    // Update errors object with validation errors
                    // console.log(response.data.errors);
                    this.errors = response.data.errors;
                } else if (response.data.status === 'failed') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.data.error,
                    });
                } else {
                    const type = (this.rr_category == 1) ? 'Office Productivity ' : 'Continuing Costs ';
                    const msg = (this.editMode == true) ? 'updated' : 'added';
                    // Success case
                    Swal.fire({
                        icon: 'success',
                        title: type + 'resource requirement ' + msg + ' successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        this.closeModal();
                        this.getResourceRequirements(this.rr_category);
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
        async getResourceRequirements(cat_id) {
            let start,end;
            this.resources = [];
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
            this.isLoading = true;
            try {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                this.searchQuery = this.searchQuery ? this.searchQuery : null;
                this.filterByAllotmentClass = this.filterByAllotmentClass ? this.filterByAllotmentClass : 0;
                this.filterByItemCategory = this.filterByItemCategory ? this.filterByItemCategory : 0;
                const latestRevNo = this.latRevNo ? this.latRevNo : null;
                await axios
                    .get("/get-resource-req/" + cat_id + "/" + start + "/" + end + "/" + this.searchQuery + "/" + agency + "/" + this.filterByAllotmentClass + "/" + this.filterByItemCategory + "/" + latestRevNo + "/" + this.rr_category)
                    .then((res) => {
                        // console.log(res);
                        this.initial_resources = res.data['resources'];
                        // Create a deep copy when assigning to resources
                        this.resources = JSON.parse(JSON.stringify(this.initial_resources));
                        this.res_years_val = [];
                        this.res_years = 1;
                        this.res_co_total = {};
                        this.res_mooe_total = {};
                        this.res_grand_total = {};

                        if (this.rr_category == 1) {
                            // Loop through each category (e.g., "A. CO", "B. MOOE")
                                Object.entries(this.resources).forEach(([category, subCategories]) => {
                                    // Initialize the category if not already initialized
                                    let categoryTotalsByYear = {};
                                    // Iterate over each subcategory
                                    Object.entries(subCategories).forEach(([subCategory, items]) => {
                                        // Iterate over each item in the subcategory
                                        Object.entries(items).forEach(([item, office]) => {
                                            office.forEach((row, index) => {
                                                this.res_years = (parseInt(row.end) - parseInt(row.start)) + 1;
                                                const years1 = row.years.map(yearObj => yearObj.year);
                                                this.res_years_val = [...new Set([...this.res_years_val, ...years1])];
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
                        } else {
                            Object.entries(this.resources).forEach(([main, categories]) => {
                                Object.entries(categories).forEach(([category, subCategories]) => {
                                    // Initialize the category if not already initialized
                                    let categoryTotalsByYear = {};
                                    Object.entries(subCategories).forEach(([subCategory, items]) => {
                                        Object.entries(items).forEach(([item, office]) => {
                                            office.forEach((row, index) => {
                                                this.res_years = (parseInt(row.end) - parseInt(row.start)) + 1;
                                                const years2 = row.years.map(yearObj => yearObj.year);
                                                this.res_years_val = [...new Set([...this.res_years_val, ...years2])];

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
                            });
                        }

                    let diagrams = res.data['diagrams'];
                    //alert(diagrams.sspID);
                    if (diagrams.sspID > 0) {
                        this.ssp_id  = diagrams.sspID ?? 0;
                        this.existing_ict_org_struct_upload = diagrams.agn_ict_orgchart ?? '';
                        this.proposed_ict_org_struct_upload = diagrams.ssp_ict_orgchart ?? '';
                        this.placement_ict_org_struct_upload = diagrams.ssp_ict_orgplcmnt ?? '';
                        this.file_existing_ictos = this.existing_ict_org_struct_upload; // Assign only after validation
                        this.file_proposed_ictos = this.proposed_ict_org_struct_upload; // Assign only after validation
                        this.file_placement_ictos = this.placement_ict_org_struct_upload; // Assign only after validation

                        // Display images only if the upload paths are not empty
                        this.$refs.img_file1.displayImage(this.existing_ict_org_struct_upload);
                        this.$refs.img_file2.displayImage(this.proposed_ict_org_struct_upload);
                        this.$refs.img_file3.displayImage(this.placement_ict_org_struct_upload);
                    }else{
                        this.ssp_id = 0;
                        this.existing_ict_org_struct_upload = '';
                        this.proposed_ict_org_struct_upload = '';
                        this.placement_ict_org_struct_upload = '';
                        this.file_existing_ictos = null;
                        this.file_proposed_ictos = null;
                        this.file_placement_ictos = null;
                        this.$refs.img_file1.displayImage(this.existing_ict_org_struct_upload);
                        this.$refs.img_file2.displayImage(this.proposed_ict_org_struct_upload);
                        this.$refs.img_file3.displayImage(this.placement_ict_org_struct_upload);
                    }

                    // Initialize the initial field data for comparison
                    this.initialField = {
                        existing_ict_org_struct_upload: this.existing_ict_org_struct_upload,
                        proposed_ict_org_struct_upload: this.proposed_ict_org_struct_upload,
                        placement_ict_org_struct_upload: this.placement_ict_org_struct_upload,
                    }
                    //Load existing values for permanent and contractual positions
                    // Existing Permanent Positions
                    this.processPositions(res.data['existing_permanent'], this.exist_permanent_pos, this.initial_exist_permanent_pos, 'prmnt_pos_id', 'prmnt_pos', false, 'totalExistingPermanent');

                    // Existing Contractual Positions
                    this.processPositions(res.data['existing_contractual'], this.exist_contractual_pos, this.initial_exist_contractual_pos, 'cos_pos_id', 'cos_pos', false, 'totalExistingContractual');

                    // Proposed Permanent Positions (with suffix "2")
                    this.processPositions(res.data['proposed_permanent'], this.prop_permanent_pos, this.initial_prop_permanent_pos, 'prmnt_pos_id2', 'prmnt_pos', true, 'totalPropPermanent');

                    // Proposed Contractual Positions (with suffix "2")
                    this.processPositions(res.data['proposed_contractual'], this.prop_contractual_pos, this.initial_prop_contractual_pos, 'cos_pos_id2', 'cos_pos', true, 'totalPropContractual');
                })
                .catch((error) => {
                    console.error('Error fetching IS data:', error);
                });
                this.checker = false;
                //validation to check for editable fields
                this.fetchUserData(agency, start, end);
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                this.isLoading = false;
            }
        },
        processPositions(dataKey, targetArray, initialArray, idPrefix, positionPrefix, useSuffix = false, totalField) {
            let positions = dataKey;
            let totalPersonnel = 0; // Variable to keep track of the total personnel

            if (positions.length > 0) {
                targetArray.splice(0); // Clear existing data
                initialArray.splice(0); // Clear existing data

                // Create a deep copy of the initial data
                initialArray.push(...positions.map(item => ({
                    [`${idPrefix}`]: item.org_id,
                    [`${positionPrefix}_desc${useSuffix ? '2' : ''}`]: item.org_position,
                    [`${positionPrefix}_sg${useSuffix ? '2' : ''}`]: item.org_sg,
                    [`${positionPrefix}_personnel${useSuffix ? '2' : ''}`]: item.org_no_personnel
                })));

                // Map each item to a new object with desired property names
                positions.forEach(item => {
                    totalPersonnel += item.org_no_personnel; // Add to total personnel
                    targetArray.push({
                        [`${idPrefix}`]: item.org_id,
                        [`${positionPrefix}_desc${useSuffix ? '2' : ''}`]: item.org_position,
                        [`${positionPrefix}_sg${useSuffix ? '2' : ''}`]: item.org_sg,
                        [`${positionPrefix}_personnel${useSuffix ? '2' : ''}`]: item.org_no_personnel
                    });
                });
                this[totalField] = totalPersonnel;
            } else {
                targetArray.splice(0); // Clear existing data
                targetArray.push({ [`${idPrefix}`]: "", [`${positionPrefix}_desc${useSuffix ? '2' : ''}`]: "", [`${positionPrefix}_sg${useSuffix ? '2' : ''}`]: "", [`${positionPrefix}_personnel${useSuffix ? '2' : ''}`]: "" });
                initialArray.push({ [`${idPrefix}`]: "", [`${positionPrefix}_desc${useSuffix ? '2' : ''}`]: "", [`${positionPrefix}_sg${useSuffix ? '2' : ''}`]: "", [`${positionPrefix}_personnel${useSuffix ? '2' : ''}`]: "" });
            }
        },
        // Now, this function can be used in both 'exist_prmnt' and 'exist_cos' cases:
        checkAndSaveDraft(module, field, err, id, index) {


            if(this.statusStage == 2 || this.statusStage == 5){
                return;
            }

        const isChanged = this.checkAndSaveChanges(module, field, err, id);
            if(isChanged) {
                this.saveAsDraft(module, field, '', id, index); // Save the changes if there's any change
            }

        },
        // Refactor the logic into a reusable function
        checkAndSaveChanges(module, field, err, id) {
            let arrayPosition = [];
            let initialArray = [];
            let positionPrefix = '';
            let positionSuffix = '';
            // Define module specific data and prefixes
            if (module === 'exist_prmnt') {
                arrayPosition = this.exist_permanent_pos;
                initialArray = this.initial_exist_permanent_pos;
                positionPrefix = 'prmnt_pos';
                positionSuffix = '';
            } else if (module === 'exist_cos') {
                arrayPosition = this.exist_contractual_pos;
                initialArray = this.initial_exist_contractual_pos;
                positionPrefix = 'cos_pos';
                positionSuffix = '';
            } else if (module === 'prop_prmnt') {
                arrayPosition = this.prop_permanent_pos;
                initialArray = this.initial_prop_permanent_pos;
                positionPrefix = 'prmnt_pos';
                positionSuffix = '2';
            } else {
                arrayPosition = this.prop_contractual_pos;
                initialArray = this.initial_prop_contractual_pos;
                positionPrefix = 'cos_pos';
                positionSuffix = '2';
            }

            // console.log("Initial Array:", JSON.stringify(initialArray));


            const isChanged = arrayPosition.some((newItem, index) => {
                // If newItem is undefined, assume there's a change and proceed with saving
                if (!newItem) {
                    console.log('Skipping comparison: newItem is missing, assuming change.');
                    return true; // Proceed with saving the draft
                }

                // If initialItem is undefined, proceed as if there's a change
                const initialItem = initialArray[index] || {}; // Default to empty object if undefined

                // Check if any field is empty or undefined
                if (
                    !newItem[`${positionPrefix}_desc${positionSuffix}`] ||
                    !newItem[`${positionPrefix}_sg${positionSuffix}`] ||
                    !newItem[`${positionPrefix}_personnel${positionSuffix}`] ||
                    newItem[`${positionPrefix}_desc${positionSuffix}`] === "" ||
                    newItem[`${positionPrefix}_sg${positionSuffix}`] === "" ||
                    newItem[`${positionPrefix}_personnel${positionSuffix}`] === ""
                ) {
                    console.log('Cannot save as draft: Some fields are empty or undefined.');
                    return false; // Skip if any required field is empty
                }

                // Check for duplicates in the array
                const isDuplicate = arrayPosition.some((otherItem, otherIndex) => {
                    return (
                        otherIndex !== index && // Don't compare to itself
                        otherItem[`${positionPrefix}_desc${positionSuffix}`] === newItem[`${positionPrefix}_desc${positionSuffix}`] // Same position description
                    );
                });

                if(isDuplicate && (field == 'prmnt_pos_desc' || field == 'prmnt_pos_desc2' || field == 'cos_pos_desc' || field == 'cos_pos_desc2')) {
                    console.log(`Cannot save as draft: Duplicate ${positionPrefix}_desc${positionSuffix} found: ${newItem[`${positionPrefix}_desc${positionSuffix}`]}`);
                    this.errors_pos[err] = ['This position has already been selected.'];
                    return false; // Skip the save action if there's a duplicate
                }

                // Check if any of the fields in newItem have been updated
                const isUpdated = (
                    (newItem[`${positionPrefix}_desc${positionSuffix}`] !== initialItem[`${positionPrefix}_desc${positionSuffix}`] && newItem[`${positionPrefix}_desc${positionSuffix}`] !== "") ||
                    (newItem[`${positionPrefix}_sg${positionSuffix}`] !== initialItem[`${positionPrefix}_sg${positionSuffix}`] && newItem[`${positionPrefix}_sg${positionSuffix}`] !== "") ||
                    (newItem[`${positionPrefix}_personnel${positionSuffix}`] !== initialItem[`${positionPrefix}_personnel${positionSuffix}`] && newItem[`${positionPrefix}_personnel${positionSuffix}`] !== "")
                );

                if (isUpdated) {
                    console.log('Field has been updated.');
                    this.errors_pos[err] = [''];

                    this.enable_autosave = true;
                    return true; // Proceed with saving the draft since there are updates
                }

                return false; // No changes detected
            });

            // console.log("Current Array:", JSON.stringify(arrayPosition));

            return isChanged; // If any item was updated, return true (indicating changes)
        },
        async editResReq(id) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            await axios
                .get("/get-res-info/" + id + "/" + this.latRevNo)
                .then((res) => {
                    //display data
                    const items = [res.data.item]; // wrap in array
                    items.forEach((row) => {
                        this.ict_item_cost = parseFloat(row.itm_cost);
                        this.frmResReq.rr_id = row.res_id;
                        this.ict_item_name = row.res_name;
                        this.frmResReq.res_ict_ongoing = row.res_ict_ongoing;
                        const option = this.ictOptions.find(option => option.value === row.res_itm_id);
                        if (option) {
                            this.frmResReq.rr_ict_item = option;
                        } else {
                            console.warn(`Option not found`);
                        }
                        this.frmResReq.rr_allot_class = row.res_aclass;

                        const option3 = this.officeOptions.find(option => option.value === row.res_ofc_id);
                        if (option3) {
                            this.frmResReq.rr_office = option3;
                        } else {
                            console.warn(`Option not found`);
                        }
                    });

                    //display list of proposed units per year
                    this.units.splice(0)
                    res.data["units"].forEach((row) => {;
                        this.units.push({ rr_prop_year: row.dst_year, rr_prop_unit: row.dst_qty, rr_prop_unit_cost: this.ict_item_cost, rr_prop_cost: this.formatCurrency(row.dst_cost) });
                        this.totalCost += parseFloat(row.dst_cost);
                        this.ict_item_cost = this.ict_item_cost + (this.ict_item_cost * .2);
                        this.currentYear = row.dst_year;

                    });
                    this.ict_item_cost = this.units[this.units.length - 1].rr_prop_unit_cost;

                    if (this.rr_category == 1) {
                        this.isOpen_add_op = true;
                    } else {
                        this.isOpen_add_cc = true;
                    }

                    this.editMode = true;
                })
                .catch((error) => {
                    console.error('Error fetching IS data:', error);
                });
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
                        this.isLoading = true;
                        axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                        const response = axios.delete('/delete-resource-requirement/' + this.frmResReq.rr_id);
                        const type = (this.rr_category == 1) ? 'Office Productivity ' : 'Continuing Costs ';
                        Swal.fire({
                            icon: 'success',
                            title: type + 'resource requirement deleted successfully.',
                            confirmButtonColor: '#0c6bcb',
                        }).then(() => {
                            this.closeModal();
                            this.isLoading = true;
                            this.getResourceRequirements(this.rr_category);
                            console.log('Item deleted:', response.data);
                        });
                    } catch (error) {
                        console.error('Error deleting item:', error);
                    }
                    finally {
                        this.isLoading = false;
                    }
                }
            });
        },

        //functions to upload files
        handleFileSelected_existing(file) {
            this.file_existing_ictos = file; // Store the selected file in the parent component
            if (this.file_existing_ictos) {
                this.errors.existing_ict_org_struct_upload = [''];
            }
        },

        handleFileSelected_proposed(file) {
            this.file_proposed_ictos = file; // Store the selected file in the parent component
            if (this.file_proposed_ictos) {
                this.errors.proposed_ict_org_struct_upload = [''];
            }
        },

        handleFileSelected_placement(file) {
            this.file_placement_ictos = file; // Store the selected file in the parent component
            if (this.file_placement_ictos) {
                this.errors.placement_ict_org_struct_upload = [''];
            }
        },
        clearError(field){
            if(field === 'res_ict_ongoing'){
                if(!this.frmResReq[field]) {
                    this.errors[field] = ['This field is required.'];
                }else{
                    this.errors[field] = [''];
                }
            }else if (field === 'existing_ictos') {
                if (this.file_existing_ictos instanceof File && this.file_existing_ictos.type.startsWith('image/')) {
                    // Valid image file
                    this.errors.existing_ict_org_struct_upload = [''];
                } else {
                    // Not a valid image file
                    this.error_msg_exst();
                }
            }else if(field === 'proposed_ictos') {
                if (this.file_proposed_ictos instanceof File && this.file_proposed_ictos.type.startsWith('image/')) {
                    // Valid image file
                    this.errors.proposed_ict_org_struct_upload = [''];
                } else {
                    // Not a valid image file
                    this.error_msg_prop();
                }
            }else {
                if (this.file_placement_ictos instanceof File && this.file_placement_ictos.type.startsWith('image/')) {
                    // Valid image file
                    this.errors.placement_ict_org_struct_upload = [''];
                } else {
                    // Not a valid image file
                    this.error_msg_plmnt();
                }
            }
        },
        error_msg_exst(value) {
            if(value == true){
                this.errors.existing_ict_org_struct_upload = ['This field is required.'];
            }else{
                this.errors.existing_ict_org_struct_upload = [''];
            }
        },
        error_msg_prop(value) {
            if(value == true){
                this.errors.proposed_ict_org_struct_upload = ['This field is required.'];
            }else{
                this.errors.proposed_ict_org_struct_upload = [''];
            }
        },
        error_msg_plmnt(value) {
            if(value == true){
                this.errors.placement_ict_org_struct_upload = ['This field is required.'];
            }else{
                this.errors.placement_ict_org_struct_upload = [''];
            }
        },

        // save image file/s
        async saveICTStructure() {
            try {
                this.isLoading = true;
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                // Create a FormData object
                const formData = new FormData();
                const agencyID = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
                formData.append('agencyID', agencyID);
                formData.append('ssp_id', this.ssp_id);
                // append the 3 image files
                formData.append('existing_ict_org_struct_upload', this.file_existing_ictos === undefined || this.file_existing_ictos === null || this.file_existing_ictos === '' ? '' : this.file_existing_ictos);
                formData.append('proposed_ict_org_struct_upload', this.file_proposed_ictos === undefined || this.file_proposed_ictos === null || this.file_proposed_ictos === '' ? '' : this.file_proposed_ictos);
                formData.append('placement_ict_org_struct_upload', this.file_placement_ictos === undefined || this.file_placement_ictos === null || this.file_placement_ictos === '' ? '' : this.file_placement_ictos);
                const startYear = (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY  : new Date().getFullYear();
                formData.append('verifyStartYear', startYear);
                formData.append('verifyEndYear', (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY  : new Date().getFullYear());
                formData.append('start_year', startYear);
                //Append the data in both tables of ict 0rg charts
                function appendFormDataForModule(formData, moduleName, dataArray) {
                    let value;
                    dataArray.forEach((positionItem, index) => {
                        for (const key in positionItem) {
                            if (positionItem.hasOwnProperty(key)) {
                                value = positionItem[key];
                                // Validate for null or undefined values
                                if (value === null || value === 'null' || value === undefined) {
                                    value = '';
                                }
                                formData.append(`${moduleName}[${index}][${key}]`, value);
                            }
                        }
                    });
                }
                //Existing Permanent Positions
                appendFormDataForModule(formData, 'exist_permanent_pos', this.exist_permanent_pos);

                //Existing Contractual Positions
                appendFormDataForModule(formData, 'exist_contractual_pos', this.exist_contractual_pos);

                //Proposed Permanent Positions
                appendFormDataForModule(formData, 'prop_permanent_pos', this.prop_permanent_pos);

                //Proposed Contractual Positions
                appendFormDataForModule(formData, 'prop_contractual_pos', this.prop_contractual_pos);

                //console.log(response);
                const response = await axios.post(
                    '/store-ict-structure', formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data',
                            'X-CSRF-TOKEN': this.getCSRFToken()
                        }
                    }
                );
                if(response.data.status === 'validation') {
                    // Update errors object with validation errors
                    this.errors = response.data.errors;
                    this.errors_pos = response.data.errors;
                }else if (response.data.status === 'failed') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.data.error,
                    });
                }else {
                    this.autosave = false;
                    // Success case
                    Swal.fire({
                        icon: 'success',
                        title: 'Resource Requirements saved successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        //window.location.reload();
                        this.getResourceRequirements(this.rr_category);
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
        // apply past revisions data
        async revisions(newRevisions) {
            if (this.latRevNo || this.latRevNo == '') {
                await this.checkYears();
                await this.handleRevisionsUpdate(newRevisions);
            }
        },
        isspStatus(newValue) {
            // console.log("🚀 ~ isspStatus ~ newValue:", newValue)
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
    }
};

</script>
