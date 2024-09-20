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
                    <!-- Button -->
                    <div class="flex items-center">
                         <!-- Input Box -->
                         <input ref="inputElement" @input="filterTable" v-show="searchExpanded" type="text"  v-model="searchQuery" placeholder="Search..." class="never-disable mt-4 mr-1 border border-gray-400 rounded px-3 py-1 transition-width duration-300 search-input" />
                        <font-awesome-icon icon="fa-solid fa-magnifying-glass" color="#0C6787" class="text-xl mt-4 mr-3" @click="toggleSearch"/>
                        <button type="button" @click="openModal(true)" 
                            :class="{'cursor-not-allowed': isDisabled}" :disabled="isDisabled"
                            class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4 ml-auto">
                            <font-awesome-icon icon="fa-solid fa-plus pr" color="#ffffff" /> Add New
                        </button>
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
                                <template v-if="coTotal > 0">
                                    <tr class="bg-sky-100">
                                        <td colspan="2"
                                            class="font-bold text-right py-3 px-5 align-text-top border-gray-300 border-b-2 border-r-2">
                                            Total CO</td>
                                        <td v-for="(row, index) in res_co_total" :key="index" colspan="2" 
                                            class="font-bold py-3 px-5 text-right align-text-top border-gray-300 border-b-2 border-r-2">
                                            {{ row.total === 0 ? '-' : formatCurrency(row.total) }}
                                        </td>
                                    </tr>
                                </template>
                                <!-- Display MOOE total     -->
                                <template v-if="mooeTotal > 0">
                                    <tr class="bg-sky-100">
                                        <td colspan="2"
                                            class="font-bold text-right py-3 px-5 align-text-top border-gray-300 border-b-2 border-r-2">
                                            Total MOOE</td>
                                        <td v-for="(row, index) in res_mooe_total" :key="index" colspan="2" 
                                            class="font-bold py-3 px-5 text-right align-text-top border-gray-300 border-b-2 border-r-2">
                                            {{ row.total === 0 ? '-' : formatCurrency(row.total) }}
                                        </td>
                                    </tr>
                                </template>
                                <!-- Display grand total     -->
                                <template v-if="grandTotal > 0">
                                    <tr class="bg-sky-100">
                                        <td colspan="2"
                                            class="font-bold text-right py-3 px-5 align-text-top border-gray-300 border-b-2 border-r-2 uppercase">
                                            Total</td>
                                        <td v-for="(row, index) in res_grand_total" :key="index" colspan="2" 
                                            class="font-bold py-3 px-5 text-right align-text-top border-gray-300 border-b-2 border-r-2">
                                            {{ row.total === "0.00" ? '-' : formatCurrency(row.total) }}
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
                        <hr class="title-hr" />
                    </p>

                    <!-- existing ict organizational structure -->
                    <div class="bg-white text-sm px-5 py-5 pb-0">

                        <strong class="py-3 text-base mt-4">Existing ICT Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="note-lbl py-3">
                            Draw your existing ICT Organizational Structure.
                            Indicate number of permanent, contractual,
                            outsourced, or project-based manpower by position.
                        </p>

                        <FileUpload :disabled="isDisabled" ref="img_file1" class="bg-transparent overflow-hidden"  :initial-value="existing_ict_org_struct_upload" @file-selected="handleFileSelected_existing"  @error-message="error_msg_exst" @clear-error="clearError('existing_ictos')" />
                        <p v-if="errors.existing_ict_org_struct_upload" class="text-red-500 text-sm mt-1 text-error">{{ errors.existing_ict_org_struct_upload[0] }}</p>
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

                        <FileUpload :disabled="isDisabled" ref="img_file2" class="bg-transparent overflow-hidden"  :initial-value="proposed_ict_org_struct_upload" @file-selected="handleFileSelected_proposed"  @error-message="error_msg_prop" @clear-error="clearError('proposed_ictos')" />
                        <p v-if="errors.proposed_ict_org_struct_upload" class="text-red-500 text-sm mt-1 text-error">{{ errors.proposed_ict_org_struct_upload[0] }}</p>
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

                        <FileUpload :disabled="isDisabled" ref="img_file3" class="bg-transparent overflow-hidden"  :initial-value="placement_ict_org_struct_upload" @file-selected="handleFileSelected_placement"  @error-message="error_msg_plmnt" @clear-error="clearError('placement_ictos')" />
                        <p v-if="errors.placement_ict_org_struct_upload" class="text-red-500 text-sm mt-1 text-error">{{ errors.placement_ict_org_struct_upload[0] }}</p>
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
                            <v-select :options="allotmentOptions" v-model="frmResReq.rr_allot_class" :disabled="isDisabled"
                                class="my-1 block border-gray-400 w-full rounded-md" id="rr_allot_class" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'rr_allot_class')" 
                                >
                            </v-select>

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
                                            @click="saveResourceRequirements" >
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
                            <v-select v-model="frmResReq.rr_allot_class" :options="allotmentOptions" :disabled="isDisabled"
                                class="my-1 block border-gray-400 w-full rounded-md" id="rr_allot_class" label="label"
                                @update:modelValue="(value) => handleSelectChange(value, 'rr_allot_class')" 
                                >
                            </v-select>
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
import '@vuepic/vue-datepicker/dist/main.css'
import { mapGetters } from 'vuex';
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
            mooeTotal: 0,
            coTotal: 0,
            year: 0,
            errors: {},

            isOpen_add_op: false,
            isOpen_add_cc: false,
            editMode: false,

            //uploaded files
            ssp_id: 0,
            file_existing_ictos: null,
            existing_ict_org_struct_upload: '',
            file_proposed_ictos: null,
            // proposed_ict_org_struct_upload: this.$page.props.get_strat !== null && this.$page.props.get_strat.ssp_ict_orgchart !== null ? this.$page.props.get_strat.ssp_ict_orgchart : '',
            proposed_ict_org_struct_upload: '',
            file_placement_ictos: null,
            // placement_ict_org_struct_upload: this.$page.props.get_strat !== null && this.$page.props.get_strat.ssp_ict_orgplcmnt !== null ? this.$page.props.get_strat.ssp_ict_orgplcmnt : '',
            placement_ict_org_struct_upload: '',
            //selected calendar year
            startCY: null,
            endCY: null,
            //search
            searchQuery: null,
            searchExpanded: false,

            initialAgencyID: 0,
            isLoading: false,
            checker: true,
        };
    },
    computed: {
        //listen to year changes from the side menu
        ...mapGetters('year', ['startYear', 'endYear']),
        ...mapGetters('agency', ['agencyID'])
    },
    mounted() {
        //Get selected calendar year
        this.getSelCY();
        //Get selected calendar year if has selected value initially
        this.getSelAgency();

        //Resource Requirements
        this.fetchOfficeOptions();
        this.fetchIctOptions();
        this.getResourceRequirements(this.rr_category);
        this.fetchOngoingICTProjOptions();
        this.fetchInfoSysOptions();
        this.fetchDatabaseOptions();


        // If there's an initial value, set it to the file property
        // if (this.existing_ict_org_struct_upload) {
        //     this.file_existing_ictos = this.existing_ict_org_struct_upload;
        // }
        // if (this.proposed_ict_org_struct_upload) {
        //     this.file_proposed_ictos = this.proposed_ict_org_struct_upload;
        // }
        // if (this.placement_ict_org_struct_upload) {
        //     this.file_placement_ictos = this.placement_ict_org_struct_upload;
        // }

    },
    methods: {
        getCSRFToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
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
        checkYears() {
             this.getResourceRequirements(this.rr_category);
        },
        //function to be call if agency changes
        checkAgency() {
            this.getResourceRequirements(this.rr_category);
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
            this.searchExpanded = !this.searchExpanded;

            setTimeout(() => {
                    this.$refs.inputElement.focus();
            }, 100);
        },
        formatCurrency(value) {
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
        openModal: function () {
            this.units.splice(0); // Clear existing data
            this.units = reactive([{ rr_prop_year: this.currentYear, rr_prop_unit: "", rr_prop_unit_cost: "", rr_prop_cost: this.formatCurrency(0) }]);

            if (this.rr_category == 1) {
                this.isOpen_add_op = true;
            } else {
                this.isOpen_add_cc = true;
                // const option4 = this.classificationOptions.find(option => option.value === 1);
                //         if (option4) {
                //             this.frmResReq.rr_classification = option4;
                //         } else {
                //             console.warn(`Option not found`);
                //         }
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
            // this.frmResReq.rr_classification = null;
            // this.frmResReq.rr_ongoing_proj = null;
            // this.frmResReq.rr_system = null;
            // this.frmResReq.rr_database = null;
            this.frmResReq.rr_id = null;
            this.ict_item_cost = 0;
            this.totalCost = 0;
            this.errors = [];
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
            item[field] = event.target.value; // Ensure v-model binding

            if (type === 'frm') {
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
            } else {
                // this.errors_mod[err] = item[field] ? null : ['This field is required.'];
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
        changeRRCategory() {
            this.getResourceRequirements(this.rr_category);
        },
        //Get ICT equipment cost
        async getItemCost(id) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            await axios
                .get("/get-item-cost/" + id)
                .then((res) => {
                    const formattedCost = this.formatCurrency(parseFloat(res.data));
                    this.totalCost = 0;
                    if (this.units.length > 0) {

                        let percentagePerYear = 0.2;
                        let cost = parseFloat(res.data);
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
                            // this.units[index].rr_prop_cost = this.formatCurrency(cost);
                            //     this.totalCost = this.totalCost + cost;
                            //     this.ict_item_cost = cost;
                            //     cost = cost + (cost * percentagePerYear);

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
                        this.ict_item_cost = res.data;
                        this.totalCost = parseFloat(res.data);
                        this.units[0].rr_prop_cost = formattedCost;
                    }
                })
                .catch((error) => {
                    console.error('Error fetching IS data:', error);
                });
        },
        async fetchIctOptions() {
            try {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get('/get-ict-items');
                this.ictOptions = response.data.map(item => ({
                    value: item.itm_id,
                    label: item.itm_name,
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
                const agencyID = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
                formData.append('agencyID', agencyID);
                formData.append('rr_id', this.frmResReq.rr_id ?? 0);
                // formData.append('rr_proj_id', this.ict_proj_id);
                formData.append('rr_proj_cat', this.rr_category);
                formData.append('rr_item_name', this.ict_item_name);
                formData.append('res_ict_ongoing', this.frmResReq.res_ict_ongoing != null ? this.frmResReq.res_ict_ongoing : '');

                if (this.frmResReq.rr_ict_item) {
                    formData.append('rr_ict_item', this.frmResReq.rr_ict_item.value);
                }
                if (this.frmResReq.rr_allot_class) {
                    formData.append('rr_allot_class', this.frmResReq.rr_allot_class.value);
                }
                if (this.frmResReq.rr_office) {
                    formData.append('rr_office', this.frmResReq.rr_office.value);
                }
            
                // if (this.frmResReq.rr_classification) {
                //     let classificationValue = this.frmResReq.rr_classification.value;
                //     formData.append('rr_classif', this.frmResReq.rr_classification.value);

                //     if (this.frmResReq.rr_ongoing_proj) {
                //         formData.append('rr_ongoing_proj', this.frmResReq.rr_ongoing_proj.value);
                //         formData.append('rr_ongoing_proj', this.frmResReq.rr_ongoing_proj.value);
                //         formData.append('rr_classif_rel_name', this.frmResReq.rr_ongoing_proj.label);
                //     }
                //     if (this.frmResReq.rr_system) {
                //         formData.append('rr_system', this.frmResReq.rr_system.value);
                //         formData.append('rr_system', this.frmResReq.rr_system.value);
                //         formData.append('rr_classif_rel_name', this.frmResReq.rr_system.label);
                //     }
                //     if (this.frmResReq.rr_database) {
                //         formData.append('rr_database', this.frmResReq.rr_database.value);
                //         formData.append('rr_database', this.frmResReq.rr_database.value);
                //         formData.append('rr_classif_rel_name', this.frmResReq.rr_database.label);
                //     }
                // }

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
                    const type = (this.rr_category == 1) ? 'Resource Requirements ' : 'Continuing Costs ';
                    const msg = (this.editMode == true) ? 'updated' : 'added';
                    // Success case
                    Swal.fire({
                        icon: 'success',
                        title: type + msg + ' successfully.',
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
                await axios
                    .get("/get-resource-req/" + cat_id + "/" + start + "/" + end + "/" + this.searchQuery + "/" + agency)
                    .then((res) => {
                        // console.log(res);
                        this.resources = res.data['resources'];
                        this.coTotal = 0;
                        this.mooeTotal = 0;
                        this.grandTotal = 0;
                        this.res_years_val = [];
                        this.res_years = 1;

                    if (this.rr_category == 1) {
                            Object.entries(res.data['resources']).forEach(([category, subCategories]) => {
                                Object.entries(subCategories).forEach(([subCategory, items]) => {
                                    Object.entries(items).forEach(([item, office]) => {
                                        office.forEach((row, index) => {
                                            this.res_years = (parseInt(row.end) - parseInt(row.start)) + 1;
                                            const years1 = row.years.map(yearObj => yearObj.year);
                                            this.res_years_val = [...new Set([...this.res_years_val, ...years1])];
                                        });
                                    });
                                });
                            });
                    } else {
                        Object.entries(res.data['resources']).forEach(([main, categories]) => {
                            Object.entries(categories).forEach(([category, subCategories]) => {
                                Object.entries(subCategories).forEach(([subCategory, items]) => {
                                    Object.entries(items).forEach(([item, office]) => {
                                        office.forEach((row, index) => {
                                            this.res_years = (parseInt(row.end) - parseInt(row.start)) + 1;
                                            const years2 = row.years.map(yearObj => yearObj.year);
                                            this.res_years_val = [...new Set([...this.res_years_val, ...years2])];
                                        });
                                    });
                                });
                            });
                        });
                    }
                    //console.log('Years:', JSON.stringify(this.res_years_val, null, 2));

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

                    axios
                        .get("/get-res-req-total/" + cat_id + "/" + this.searchQuery + "/" + agency + "/" + start + "/" + end)
                        .then((res) => {

                            this.res_co_total = res.data['co'];
                            this.res_co_total.forEach((row) => {
                                this.coTotal += parseFloat(row.total);
                            });

                            this.res_mooe_total = res.data['mooe'];
                            this.res_mooe_total.forEach((row) => {
                                this.mooeTotal += parseFloat(row.total);
                            });

                            this.res_grand_total = res.data['gtotal'];
                            this.res_grand_total.forEach((row) => {
                                this.grandTotal += parseFloat(row.total);
                            });

                        })
                        .catch((error) => {
                            console.error('Error fetching IS data:', error);
                        });
                })
                .catch((error) => {
                    console.error('Error fetching IS data:', error);
                });
                this.checker = false;
                //validation to check for editable fields
                this.fetchUserData(agency);
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                this.isLoading = false;
            }    
        },
        async editResReq(id) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            await axios
                .get("/get-res-info/" + id)
                .then((res) => {

                    //display data
                    res.data["item"].forEach((row) => {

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

                        const option2 = this.allotmentOptions.find(option => option.value === row.res_aclass);
                        if (option2) {
                            this.frmResReq.rr_allot_class = option2;
                        } else {
                            console.warn(`Option not found`);
                        }

                        const option3 = this.officeOptions.find(option => option.value === row.res_ofc_id);
                        if (option3) {
                            this.frmResReq.rr_office = option3;
                        } else {
                            console.warn(`Option not found`);
                        }

                        // //cotinuing costs
                        // const option4 = this.classificationOptions.find(option => option.value === row.res_classif);
                        // if (option4) {
                        //     this.frmResReq.rr_classification = option4;
                        // } else {
                        //     console.warn(`Option not found`);
                        // }

                        // if (row.res_classif == 1) {
                        //     const option5 = this.ongoingProjOptions.find(option => option.value === row.res_classif_related);
                        //     if (option5) {
                        //         this.frmResReq.rr_ongoing_proj = option5;
                        //     } else {
                        //         console.warn(`Option not found`);
                        //     }
                        // } else if (row.res_classif == 2) {
                        //     const option5 = this.infoSysOptions.find(option => option.value === row.res_classif_related);
                        //     if (option5) {
                        //         this.frmResReq.rr_system = option5;
                        //     } else {
                        //         console.warn(`Option not found`);
                        //     }
                        // } else {
                        //     const option5 = this.infoDbaseOptions.find(option => option.value === row.res_classif_related);
                        //     if (option5) {
                        //         this.frmResReq.rr_database = option5;
                        //     } else {
                        //         console.warn(`Option not found`);
                        //     }
                        // }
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
                        this.isLoading = true;
                        axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                        const response = axios.delete('/delete-resource-requirement/' + this.frmResReq.rr_id);
                        const type = (this.rr_category == 1) ? 'Resource Requirements ' : 'Continuing Costs ';
                        Swal.fire({
                            icon: 'success',
                            title: type + 'deleted successfully.',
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

                if(this.startYear > 0 && this.endYear > 0){ //dynamic year value
                    formData.append('start_year', this.startYear);
                }else{ // initial year value if any
                    formData.append('start_year', this.startCY);
                }

                const response = await axios.post(
                    '/store-ict-structure', formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data',
                            'X-CSRF-TOKEN': this.getCSRFToken()
                        }
                    }
                );
                // console.log(response);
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
        startYear: 'checkYears',
        endYear: 'checkYears',
        agencyID: 'checkAgency',
    }
};

</script>