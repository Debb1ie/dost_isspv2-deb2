<template>
    <div class="mx-5 pt-2 p-5 text-gray-700 bg-white rounded-b-2xl rounded-r-2xl bg-sidebar">
        
            <!-- @submit.prevent="submit" -->
            <!-- <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8 "
                role="alert" v-bind="$page" v-if="$page.props.flash.message">
                <div class="flex">
                    <div>
                        <p class="text-sm">
                            {{ $page.props.flash.message }}
                        </p>
                    </div>
                </div>
            </div> -->
        <form>
            <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-11 mb-10">
                <div class="flex items-center justify-between">
                    <!-- ICT Project options -->
                    <select @change="changeRRCategory"
                            class="uppercase mt-4 ml-4 my-1 block w-80 border-gray-400 bg-sidebar text-white rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" v-model="rr_category">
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
                        <!-- <input @input="filterTable" v-show="searchExpanded" type="text" v-model="searchQuery" placeholder="Search..." class="mt-4 mr-1 border border-gray-400 rounded px-3 py-1 transition-width duration-300 search-input" /> -->
                        <!-- <font-awesome-icon icon="fa-solid fa-magnifying-glass" color="#0C6787" class="text-xl mt-4 mr-3" @click="toggleSearch"/> -->
                        <button type="button" @click="openModal(true)" class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4 ml-auto">
                            <font-awesome-icon icon="fa-solid fa-plus pr" color="#ffffff" /> Add New
                        </button>
                    </div>
                </div>
                <div class="p-4 max-h-96 overflow-y-auto">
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
                                <td :colspan="res_years" scope="colgroup" class="mx-5 p-3 text-center text-white">
                                    <b>PROPOSED NUMBER OF UNITS</b>
                                </td>
                            </tr>      
                            <tr  class="border mx-5 p-3 text-black text-center bg-container">
                                <td v-for="n in res_years" :key="n" scope="col"
                                    class="mx-5border-white text-black text-center border-r-2 border-b-2">
                                    Year {{ n }}
                                </td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="res_years > 0"><td></td></tr>
                                                <tr v-else>
                                                    <td :colspan="res_years + 3" class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                                        No data to display.
                                                    </td>
                                                </tr>

                                                <!-- Display Office Productivity -->
                                                <template v-if="rr_category == 1" v-for="(subCategories, category) in resources" :key="category">
                                                    <!-- Row for Category -->
                                                    <tr>
                                                        <td :colspan="res_years + 3" class="py-1 px-5 text-left align-text-top">{{ category }}</td>
                                                    </tr>
                                                    <!-- Rows for Sub-Category-->
                                                    <template v-for="(items, subCategory) in subCategories" :key="subCategory">
                                                        <tr>
                                                        <td :colspan="res_years + 3" class="indent-7 py-1 italic font-bold px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                            {{ subCategory }}</td>
                                                        </tr>
                                                        <!-- Rows for Items -->
                                                        <template v-for="(offices, item) in items" :key="item">
                                                            <template v-for="(row, index) in offices" >
                                                            <tr class="bg-sky-100 hover:bg-gray-100 hover:cursor-pointer" @click="editResReq(row.res_id)">
                                                                <td class="py-3 px-5 font-bold text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                                    <span v-if="index == 0">
                                                                        <ul class="list-disc pl-16">
                                                                            <li >{{ row.item }}</li>
                                                                        </ul>
                                                                    </span>
                                                                </td>
                                                                <td class="ms-5 py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">{{ row.office }}</td>
                                                                <td v-for="(unit, unitIndex) in row.years" :key="unitIndex"
                                                                    class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                                                    {{ unit.value }}
                                                                </td>
                                                              
                                                            </tr>
                                                            </template>
                                                        </template>
                                                    </template>
                                                </template>
                                                <!-- Display Continuing Costs -->
                                                <template v-if="rr_category == 2" v-for="(categories, main) in resources" :key="main">
                                                    <!-- Row for Main -->
                                                    <tr>
                                                        <td :colspan="res_years + 3" class="py-1 px-5 text-left align-text-top font-bold underline underline-offset-4 uppercase">{{ main }}</td>
                                                    </tr>
                                                    <template v-for="(subCategories, category) in categories" :key="category">
                                                        <!-- Row for Category -->
                                                        <tr>
                                                            <td :colspan="res_years + 3" class="py-1 px-5 text-left align-text-top">{{ category }}</td>
                                                        </tr>
                                                        <!-- Rows for Sub-Category-->
                                                        <template v-for="(items, subCategory) in subCategories" :key="subCategory">
                                                            <tr>
                                                            <td :colspan="res_years + 3" class="indent-7 py-1 italic font-bold px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                                {{ subCategory }}</td>
                                                            </tr>
                                                            <!-- Rows for Items -->
                                                            <template v-for="(offices, item) in items" :key="item">
                                                                <template v-for="(row, index) in offices" >
                                                                <tr class="bg-sky-100 hover:bg-gray-100 hover:cursor-pointer" @click="editResReq(row.res_id)">
                                                                    <td class="py-3 px-5 font-bold text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                                                        <span v-if="index == 0">
                                                                            <ul class="list-disc pl-16">
                                                                                <li >{{ row.item }}</li>
                                                                            </ul>
                                                                        </span>
                                                                    </td>
                                                                    <td class="ms-5 py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">{{ row.office }}</td>
                                                                    <td v-for="(unit, unitIndex) in row.years" :key="unitIndex"
                                                                        class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                                                        {{ unit.value }}
                                                                    </td>
                                                                
                                                                </tr>
                                                                </template>
                                                            </template>
                                                        </template>
                                                    </template>
                                                </template>
                                                <!-- Display CO total     -->
                                                <template v-if="res_co_total.length > 0">
                                                    <tr>
                                                        <td colspan="2" class="font-bold text-right py-3 px-5 align-text-top border-gray-300 border-b-2 border-r-2">Total CO</td>
                                                        <td v-for="(row, index) in res_co_total" :key="index"
                                                                        class="font-bold py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                                                        {{  formatCurrency(row.total) }}
                                                        </td>
                                                    </tr>
                                                </template>
                                                <!-- Display MOOE total     -->
                                                <template v-if="res_mooe_total.length > 0">
                                                    <tr>
                                                        <td colspan="2" class="font-bold text-right py-3 px-5 align-text-top border-gray-300 border-b-2 border-r-2">Total MOOE</td>
                                                        <td v-for="(row, index) in res_mooe_total" :key="index"
                                                                        class="font-bold py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                                                        {{  formatCurrency(row.total) }}
                                                        </td>
                                                    </tr>
                                                </template>
                                                <!-- Display grand total     -->
                                                <template v-if="res_grand_total.length > 0">
                                                    <tr>
                                                        <td colspan="2" class="font-bold text-right py-3 px-5 align-text-top border-gray-300 border-b-2 border-r-2 uppercase">Total</td>
                                                        <td v-for="(row, index) in res_grand_total" :key="index"
                                                                        class="font-bold py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                                                        {{  formatCurrency(row.total) }}
                                                        </td>
                                                    </tr>
                                                </template>
                        </tbody>

                    </table>
                </div>
            </div>
        
            <!-- ict organizational structure -->
            <div class=" rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <p class="font-bold text-blue text-lg pt-5 pb-1 px-5 ">
                        ICT ORGANIZATIONAL STRUCTURE
                    </p>

                    <!-- existing ict organizational structure -->
                    <div class="bg-white text-sm px-5 py-5 pb-0">

                        <strong class="py-3 text-sm">Existing ICT Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="text-sm py-3">
                            Draw your existing ICT Organizational Structure.
                            Indicate number of permanent, contractual,
                            outsourced, or project-based manpower by position.
                        </p>

                        <!-- <FileUpload class="bg-transparent overflow-hidden" hidden/> -->
                        <div class="mt-8">
                            <div class="image-upload rounded-lg">
                                <div class="drop-zone rounded-lg" @drop="dropHandler_exist" @dragover.prevent
                                    :class="{ 'drag-over': isDragOver_exist }">

                                    <center>
                                        <div v-if="image_exist" class="image-preview">
                                            <span class="delete-icon" @click="deleteImage('img_exist');">&#10006;</span>
                                            <img :src="image_exist" alt="Uploaded Image">
                                            <hr class="mt-5 img-hr">
                                        </div>
                                    </center>
                                    <font-awesome-icon icon="fa-solid fa-cloud-arrow-up" class="icon-large mt-4"
                                        color="#0C6787" /><br>
                                    <p class="mt-4">Drag and drop your filesss here<br> or</p><br>
                                    <button type="button" @click="openFileInput_exist">Browse</button>
                                    <input ref="fileInput_exist" type="file" name="file_existing_structure"
                                        id="file_existing_structure" style="display: none;" @change="fileSelected_exist"
                                        accept="image/*" required />
                                    <p class="mt-4 text-gray-400">Maximum file size: 10 MB</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- proposed ict organizational structure -->
                    <div class="bg-white text-sm px-5 py-5 pb-0">

                        <strong class="py-3 text-sm">Proposed ICT Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="text-sm py-3">
                            Illustrate your proposed ICT Organizational
                            Structure. Indicate number of permanent,
                            contractual, outsourced, or project-based manpower
                            by position.
                        </p>

                        <!-- <FileUpload class="bg-transparent overflow-hidden" hidden/> -->
                        <div class="mt-8">
                            <div class="image-upload rounded-lg">
                                <div class="drop-zone rounded-lg" @drop="dropHandler_proposed" @dragover.prevent
                                    :class="{ 'drag-over': isDragOver_proposed }">
                                    <center>
                                        <div v-if="image_proposed" class="image-preview">
                                            <span class="delete-icon"
                                                @click="deleteImage('img_proposed');">&#10006;</span>
                                            <img :src="image_proposed" alt="Uploaded Image" />
                                            <hr class="mt-5 img-hr">
                                        </div>
                                    </center>
                                    <font-awesome-icon icon="fa-solid fa-cloud-arrow-up" class="icon-large mt-4"
                                        color="#0C6787" /><br>
                                    <p class="mt-4">Drag and drop your file here<br> or</p><br>
                                    <button type="button" @click="openFileInput_proposed">Browse</button>
                                    <input ref="fileInput_proposed" type="file" name="file_proposed_structure"
                                        id="file_proposed_structure" style="display: none;"
                                        @change="fileSelected_proposed" accept="image/*" required />
                                    <p class="mt-4 text-gray-400">Maximum file size: 10 MB</p>
                                </div>
                            </div>
                            <p v-if="errors.file_org_chart" class="text-red-500 text-xs text-error">{{
            errors.file_org_chart[0] }}</p>
                        </div>
                    </div>

                    <!-- placement of the proposed ict organizational structure in the agency organizational chart -->
                    <div class="bg-white text-sm px-5 py-5 pb-0">

                        <strong class="py-3 text-sm">Placement of the Proposed ICT Organizational Structure in the
                            Agency Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="text-sm py-3">
                            Show how your proposed ICT organizational
                            structure will be placed in the Organizational
                            Chart. Specify what office will have direct
                            supervision and control over it.
                        </p>

                        <!-- <FileUpload class="bg-transparent overflow-hidden" hidden/> -->
                        <div class="mt-8 mb-5">
                            <div class="image-upload rounded-lg">
                                <div class="drop-zone rounded-lg" @drop="dropHandler_placement" @dragover.prevent
                                    :class="{ 'drag-over': isdragOver_placement }">
                                    <center>
                                        <div v-if="image_placement" class="image-preview">
                                            <span class="delete-icon"
                                                @click="deleteImage('img_placement');">&#10006;</span>
                                            <img :src="image_placement" alt="Uploaded Image" />
                                            <hr class="mt-5 img-hr">
                                        </div>
                                    </center>
                                    <font-awesome-icon icon="fa-solid fa-cloud-arrow-up" class="icon-large mt-4"
                                        color="#0C6787" /><br>
                                    <p class="mt-4">Drag and drop your file here<br> or</p><br>
                                    <!-- <input type="file" @change="fileSelected" /> -->
                                    <button type="button" @click="openFileInputOC">Browse</button>
                                    <input ref="fileInput_placement" type="file" name="file_placement_structure"
                                        id="file_placement_structure" style="display: none;" @change="fileSelected_placement"
                                        accept="image/*" required />
                                    <p class="mt-4 text-gray-400">Maximum file size: 10 MB</p>
                                </div>
                            </div>
                            <p v-if="errors.file_org_chart" class="text-red-500 text-xs text-error">{{
            errors.file_org_chart[0] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-row justify-end">

                <!-- Cancel button -->
                <button type="button"
                    class="inline-flex items-center px-10 py-3 mb-5 ml-5 mr-2 bg-container border border-transparent rounded-xl font-semibold text-sm text-black capitalize tracking-widest hover:bg-white focus:bg-white active:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    @click="cancel">
                    Cancel
                </button>

                <!-- Save button -->
                <button type="submit"
                    class="inline-flex items-center px-10 py-3 mb-5 ml-5 mr-5 bg-white border border-transparent rounded-xl font-semibold text-sm text-black capitalize tracking-widest hover:bg-teal-100 focus:bg-white active:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    wire:click.prevent="storeOrgStruct(); storeISnetwork()" @click="save(form); save2(network);">
                    Save
                </button>

            </div>
        </form>

    <!-- Add Office Productivity -->
    <Modal :show="isOpen_add_op">
            <div class="rounded-pnl sm\:max-w-4xl">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                            <label>Office Productivity</label>  
                            <button @click="closeModal()">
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
                                    <v-select :options="ictOptions" v-model="frmResReq.rr_ict_item" class="my-1 block border-gray-400 w-full rounded-md" id="rr_ict_item" 
                                        label="label" @update:modelValue="(value) => handleSelectChange(value, 'rr_ict_item')" placeholder="Select ICT Item">
                                    </v-select>
                                <p v-if="errors.rr_ict_item" class="text-red-500 text-sm text-error">{{ errors.rr_ict_item[0] }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Allotment Class</span>
                                <p class="text-xs text-gray-500 mb-2">Classify the item into Allotment Class</p>
                                      <v-select :options="allotmentOptions" v-model="frmResReq.rr_allot_class" class="my-1 block border-gray-400 w-full rounded-md" id="rr_allot_class" 
                                        label="label" @update:modelValue="(value) => handleSelectChange(value, 'rr_allot_class')" placeholder="Select Allotment Class">
                                    </v-select>
                                    
                                <p v-if="errors.rr_allot_class" class="text-red-500 text-sm text-error">{{ errors.rr_allot_class[0] }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text mb-1">Office</span>
                                <p class="text-xs text-gray-500 mb-2">Indicate the location where the ICT items will be displayed</p>
                                    <v-select v-model="frmResReq.rr_office" :options="officeOptions" class="my-1 block border-gray-400 w-full rounded-md" id="rr_office" 
                                        label="label" @update:modelValue="(value) => handleSelectChange(value, 'rr_office')" placeholder="Select Office"></v-select>
                                <p v-if="errors.rr_office" class="text-red-500 text-sm text-error">{{ errors.rr_office[0] }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <div class="flex space-x-4 mt-4">
                                <div class="flex-1">
                                    <span class="flex flex-row label-text mb-1">Proposed Number of Units to be Deployed per Year</span>
                                    <p class="text-xs text-gray-500 mb-1">Specfiy the number of units to be deployed</p>
                                </div>
                                <div class="w-40 pl-14">
                                    Total: <span class="font-bold text-lg" style="color: #0B6687">{{ formatCurrency(totalCost) }}</span></div>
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
                                                <VueDatePicker text-input year-picker hide-input-icon class="my-1 block border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" ref="datepicker" 
                                                :min-date="minDate"
                                                :max-date="maxDate"
                                                v-model="item.rr_prop_year" @closed="handleDatePicker(index)" >
                                                <!-- ref="datepicker" @closed="checkDateFrom('ict_yr_from','ict_yr_to')"> -->
                                                    <template #clear-icon="">
                                                        <font-awesome-icon icon="fa-solid fa-calendar-days" class="input-slot-image mt-1" />
                                                    </template>
                                                </VueDatePicker>
                                                <p v-if="errors[`units.${index}.rr_prop_year`]" class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors[`units.${index}.rr_prop_year`][0] }}
                                            </p>
                                            </div>
                                    </div>
                                    <div class="flex-1">
                                        <TextInput v-model="item.rr_prop_unit" @input="handleInput($event, item, `units.${index}.rr_prop_unit`, 'rr_prop_unit','frm')" 
                                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white block w-full rounded-md"
                                                />
                                            <p v-if="errors[`units.${index}.rr_prop_unit`]" class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors[`units.${index}.rr_prop_unit`][0] }}
                                            </p>
                                    </div>
                                    <div class="flex-1">
                                        <TextInput v-model="item.rr_prop_cost"
                                                class="focus:outline-none focus:ring-0 border-0 border-gray-300 square-md shadow-none  bg-white w-full block rounded-md" 
                                                placeholder="Amount in Peso (₱)" @input="handleInput($event, item, `units.${index}.rr_prop_cost`, 'rr_prop_cost','frm')" readonly/>
                                                <!-- @blur="formatAmount(item, 'rr_prop_cost')" -->
                                            <p v-if="errors[`units.${index}.rr_prop_cost`]" class="text-red-500 text-sm mt-1 text-error">
                                                {{ errors[`units.${index}.rr_prop_cost`][0] }} </p>
                                    </div>
                                    <div class="w-7 flex items-center justify-center h-auto">
                                         <!-- Button add and minus -->
                                         <div v-if="index === 0">
                                                    <font-awesome-icon icon="fa-solid fa-circle-plus" class="text-xl cursor-pointer" style="color: #0B6687"
                                                    @click="addRowUnit(index)" />
                                            </div>
                                            <div v-if="index > 0">
                                                <font-awesome-icon icon="fa-solid fa-circle-minus" class="text-xl cursor-pointer" style="color: #0B6687"
                                                    @click="removeRowUnit(index)" />
                                            </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-6"></div>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div v-show="!editMode">
                                <SecondaryButton class="border-btn text-base mr-2" @click="closeModal()">Cancel</SecondaryButton>
                                <PrimaryButton type="button" class="bg-sidebar text-base"
                                    @click="saveResourceRequirements" v-show="!editMode">
                                    Save
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-1" v-show="editMode">
                                <SecondaryButton class="border-btn text-base"
                                    @click="delResReq()">
                                    Delete
                                </SecondaryButton>
                                <PrimaryButton type="button" class="bg-sidebar text-base"
                                    @click="saveResourceRequirements">
                                    Update
                                </PrimaryButton>
                            </div>
                        </div>
                    </form>
                </div>  
            </div>
    </Modal>

      <!-- Add Continuin Costs -->
      <Modal :show="isOpen_add_cc">
        <div class="rounded-pnl sm\:max-w-4xl">
            <div>
                <div>
                    <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                        <label>Continuing Costs</label>  
                        <button @click="closeModal()">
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
                    <div class="mt-6 mx-5">
                        <span class="flex flex-row label-text mb-1">Classification</span>
                                <v-select :options="classificationOptions" v-model="frmResReq.rr_classification" class="my-1 block border-gray-400 w-full rounded-md" id="rr_classif" 
                                    label="label" @update:modelValue="(value) => handleSelectChange(value, 'rr_classif')" placeholder="Select Classification">
                                </v-select>
                            <p v-if="errors.rr_classif" class="text-red-500 text-sm text-error">{{ errors.rr_classif[0] }}</p>
                    </div>
                    <div v-if="frmResReq.rr_classification && frmResReq.rr_classification.value == 1" class="mt-6 mx-5">
                        <span class="flex flex-row label-text mb-1">Name of Ongoing ICT Project</span>
                                <v-select :options="ongoingProjOptions" v-model="frmResReq.rr_ongoing_proj" class="my-1 block border-gray-400 w-full rounded-md" id="rr_ongoing_proj" 
                                    label="label" @update:modelValue="(value) => handleSelectChange(value, 'rr_ongoing_proj')" placeholder="Select Ongoing ICT Project">
                                </v-select>
                            <p v-if="errors.rr_ongoing_proj" class="text-red-500 text-sm text-error">{{ errors.rr_ongoing_proj[0] }}</p>
                    </div>
                    <div v-else-if="frmResReq.rr_classification && frmResReq.rr_classification.value  == 2" class="mt-6 mx-5">
                        <span class="flex flex-row label-text mb-1">Name of Information System / Sub-System</span>
                                <v-select :options="infoSysOptions" v-model="frmResReq.rr_system" class="my-1 block border-gray-400 w-full rounded-md" id="rr_system" 
                                    label="label" @update:modelValue="(value) => handleSelectChange(value, 'rr_system')" placeholder="Select Operational Information System">
                                </v-select>
                            <p v-if="errors.rr_system" class="text-red-500 text-sm text-error">{{ errors.rr_system[0] }}</p>
                    </div>
                    <div v-else-if="frmResReq.rr_classification && frmResReq.rr_classification.value  == 3" class="mt-6 mx-5">
                        <span class="flex flex-row label-text mb-1">Name of Database</span>
                                <v-select :options="infoDbaseOptions" v-model="frmResReq.rr_database" class="my-1 block border-gray-400 w-full rounded-md" id="rr_database" 
                                    label="label" @update:modelValue="(value) => handleSelectChange(value, 'rr_database')" placeholder="Select Operation Database">
                                </v-select>
                            <p v-if="errors.rr_database" class="text-red-500 text-sm text-error">{{ errors.rr_database[0] }}</p>
                    </div>
                    <div class="mt-6 mx-5">
                        <span class="flex flex-row label-text mb-1">ICT Item</span>
                            <p class="text-xs text-gray-500 mb-2">Indicate the ICT item to be dsiplayed.</p>
                                <v-select :options="ictOptions" v-model="frmResReq.rr_ict_item" class="my-1 block border-gray-400 w-full rounded-md" id="rr_ict_item" 
                                    label="label" @update:modelValue="(value) => handleSelectChange(value, 'rr_ict_item')" placeholder="Select ICT Item">
                                </v-select>
                            <p v-if="errors.rr_ict_item" class="text-red-500 text-sm text-error">{{ errors.rr_ict_item[0] }}</p>
                    </div>
                    <div class="mt-6 mx-5">
                        <span class="flex flex-row label-text mb-1">Allotment Class</span>
                            <p class="text-xs text-gray-500 mb-2">Classify the item into Allotment Class</p>
                                <v-select v-model="frmResReq.rr_allot_class" :options="allotmentOptions" class="my-1 block border-gray-400 w-full rounded-md" id="rr_allot_class" 
                                    label="label" @update:modelValue="(value) => handleSelectChange(value, 'rr_allot_class')" placeholder="Select Allotment Class">
                            </v-select>
                            <p v-if="errors.rr_allot_class" class="text-red-500 text-sm text-error">{{ errors.rr_allot_class[0] }}</p>
                    </div>
                    <div class="mt-6 mx-5">
                        <span class="flex flex-row label-text mb-1">Office</span>
                            <p class="text-xs text-gray-500 mb-2">Indicate the location where the ICT items will be displayed.</p>
                                <v-select v-model="frmResReq.rr_office" :options="officeOptions" class="my-1 block border-gray-400 w-full rounded-md" id="rr_office" 
                                    label="label" @update:modelValue="(value) => handleSelectChange(value, 'rr_office')" placeholder="Select Office"></v-select>
                            <p v-if="errors.rr_office" class="text-red-500 text-sm text-error">{{ errors.rr_office[0] }}</p>
                    </div>
                    <div class="mt-6 mx-5">
                        <div class="flex space-x-4 mt-4">
                            <div class="flex-1">
                                <span class="flex flex-row label-text mb-1">Proposed Number of Units to be Deployed per Year</span>
                                <p class="text-xs text-gray-500 mb-1">Specfiy the number of units to be deployed</p>
                            </div>
                            <div class="w-40 pl-14">
                                Total: <span class="font-bold text-lg" style="color: #0B6687">{{ formatCurrency(totalCost) }}</span></div>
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
                                            <VueDatePicker text-input year-picker hide-input-icon class="my-1 block border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" ref="datepicker" 
                                            :min-date="minDate"
                                            :max-date="maxDate"
                                            v-model="item.rr_prop_year" @closed="handleDatePicker(index)" >
                                            <!-- ref="datepicker" @closed="checkDateFrom('ict_yr_from','ict_yr_to')"> -->
                                                <template #clear-icon="">
                                                    <font-awesome-icon icon="fa-solid fa-calendar-days" class="input-slot-image mt-1" />
                                                </template>
                                            </VueDatePicker>
                                            <p v-if="errors[`units.${index}.rr_prop_year`]" class="text-red-500 text-sm mt-1 text-error">
                                            {{ errors[`units.${index}.rr_prop_year`][0] }}
                                        </p>
                                        </div>
                                </div>
                                <div class="flex-1">
                                    <TextInput v-model="item.rr_prop_unit" @input="handleInput($event, item, `units.${index}.rr_prop_unit`, 'rr_prop_unit','frm')" 
                                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white block w-full rounded-md"
                                            />
                                        <p v-if="errors[`units.${index}.rr_prop_unit`]" class="text-red-500 text-sm mt-1 text-error">
                                            {{ errors[`units.${index}.rr_prop_unit`][0] }}
                                        </p>
                                </div>
                                <div class="flex-1">
                                    <TextInput v-model="item.rr_prop_cost"
                                            class="focus:outline-none focus:ring-0 border-0 border-gray-300 square-md shadow-none  bg-white w-full block rounded-md" 
                                            placeholder="Amount in Peso (₱)" @input="handleInput($event, item, `units.${index}.rr_prop_cost`, 'rr_prop_cost','frm')" readonly/>
                                            <!-- @blur="formatAmount(item, 'rr_prop_cost')" -->
                                        <p v-if="errors[`units.${index}.rr_prop_cost`]" class="text-red-500 text-sm mt-1 text-error">
                                            {{ errors[`units.${index}.rr_prop_cost`][0] }} </p>
                                </div>
                                <div class="w-7 flex items-center justify-center h-auto">
                                        <!-- Button add and minus -->
                                        <div v-if="index === 0">
                                                <font-awesome-icon icon="fa-solid fa-circle-plus" class="text-xl cursor-pointer" style="color: #0B6687"
                                                @click="addRowUnit(index)" />
                                        </div>
                                        <div v-if="index > 0">
                                            <font-awesome-icon icon="fa-solid fa-circle-minus" class="text-xl cursor-pointer" style="color: #0B6687"
                                                @click="removeRowUnit(index)" />
                                        </div>
                                </div>
                            </div>
                        </div>
                        <div class="mb-6"></div>
                    </div>
                    <div class="border-b border-gray-400 mt-8"></div>
                    <!-- save and update button -->
                    <div class="mt-8 flex flex-row justify-end">
                        <div v-show="!editMode">
                            <SecondaryButton class="border-btn text-base mr-2" @click="closeModal()">Cancel</SecondaryButton>
                            <PrimaryButton type="button" class="bg-sidebar text-base"
                                @click="saveResourceRequirements" v-show="!editMode">
                                Save
                            </PrimaryButton>
                        </div>
                        <div class="flex flex-row gap-1" v-show="editMode">
                            <SecondaryButton class="border-btn text-base"
                                @click="delResReq()">
                                Delete
                            </SecondaryButton>
                            <PrimaryButton type="button" class="bg-sidebar text-base"
                                @click="saveResourceRequirements">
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
import { reactive, ref } from "vue";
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
    props: ["data", "errors", "title"],
    data() {
        return {
            rr_category: 1,

            frmResReq: {
                rr_id: 0,   
                rr_ict_item: null,
                rr_allot_class: null,
                rr_office: null,
                rr_classification: null,
                rr_ongoing_proj: null,
                rr_system: null,
                rr_database: null,
                rr_system: null,
            },

            currentYear: new Date().getFullYear(),
            resources: [],
            res_years: 3,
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
                                {value: 1, label: 'Capital Outlay'},
                                {value: 2, label: 'Maintenance and Other Operating Expenses'}
                            ],
            classificationOptions: [
                                {value: 1, label: 'Ongoing ICT Project'},
                                {value: 2, label: 'Operational Information System'},
                                {value: 3, label: 'Operational Database'}
                            ],
            units: reactive([{rr_year: "", rr_unit: "", rr_cost: ""}]),
            totalCost: 0,

            errors: {},

            isOpen_add_op: false,
            isOpen_add_cc: false,
            editMode: false,

            year: 0,
        };
    },
    mounted() {
        //Resource Requirements
        this.fetchOfficeOptions();
        this.fetchIctOptions();
        this.getResourceRequirements(this.rr_category);
        this.fetchOngoingICTProjOptions();
        this.fetchInfoSysOptions();
        this.fetchDatabaseOptions();
        
    },
    methods: {
        
        getCSRFToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        },
        formatCurrency(value) {
            // Parse the value to a float
            const numberValue = parseFloat(value);

            // Handle invalid numbers
            if (isNaN(numberValue)) {
                return '₱ 0.00';
            }

            if (value === 0) {
                return '₱ 0.00';
            }
            return '₱ ' + numberValue.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
        handleSelectChange: function(value, id) {
            if (typeof value === 'object' && value !== null) {
                this.errors[id] = [''];
                if(id == "rr_ict_item"){
                    this.ict_item_name = value.label;
                    this.getItemCost(value.value);
                }
            }else{
                this.errors[id] = ['This field is required.'];
            }
        },
        openModal: function () {
            this.units.splice(0); // Clear existing data
            this.units = reactive([{rr_prop_year: this.currentYear, rr_prop_unit: "", rr_prop_cost: this.formatCurrency(0)}]);
           
            if(this.rr_category == 1){
                this.isOpen_add_op = true;
            }else{
                this.isOpen_add_cc = true;
            }
        },
        addRowUnit: function() {
            if(this.ict_item_cost > 0){
                const percentagePerYear = 0.2;
                const cost = parseFloat(this.ict_item_cost);
                // Calculate the new cost with 20% increment
                const newCost = cost + (cost * percentagePerYear);
                // Store the result as a number, formatted to two decimal places
                this.ict_item_cost = parseFloat(newCost);
                this.totalCost += parseFloat(this.ict_item_cost);
            }
            this.currentYear++;
            this.units.push({rr_prop_year: this.currentYear, rr_prop_unit: "", rr_prop_cost:  this.formatCurrency(this.ict_item_cost)});
        },
        removeRowUnit: function(index) {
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
                            title: 'Successfully Deleted.',
                            confirmButtonColor: '#0c6bcb',
                        }).then(() => {
                            const removePesoComma =  this.units[index].rr_prop_cost.replace(/[₱,]/g, '');
                            const removePesoCommaLastUnit =  this.units[this.units.length - 2].rr_prop_cost.replace(/[₱,]/g, '');
                            this.totalCost = this.totalCost - parseFloat(removePesoComma);
                            this.ict_item_cost = parseFloat(removePesoCommaLastUnit);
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
            if(this.rr_category == 1){
                this.isOpen_add_op = false;
            }else{
                this.isOpen_add_cc = false;
            }
            this.getResourceRequirements(this.rr_category);
            this.editMode = false;
            this.currentYear = new Date().getFullYear();
            this.units.splice(0); // Clear existing data
            this.units = reactive([{rr_prop_year: this.currentYear, rr_prop_unit: "", rr_prop_cost: this.formatCurrency(0)}]);
            this.frmResReq.rr_ict_item = null;
            this.frmResReq.rr_allot_class = null;
            this.frmResReq.rr_office = null;
            this.frmResReq.rr_classification = null;
            this.frmResReq.rr_ongoing_proj = null;
            this.frmResReq.rr_system = null;
            this.frmResReq.rr_database = null;
            this.frmResReq.rr_id = null;
            this.ict_item_cost = 0;
            this.totalCost = 0;
            this.errors = [];
        },
        handleDatePicker(index){

            const value = this.units[index].rr_prop_year;

            //display validations
            for (let i = 0; i < this.units.length; i++) {
                if (i != index && this.units[i].rr_prop_year == value){
                    this.errors[`units.${index}.rr_prop_year`] = ['Selected Year already exists.'];
                    break;
                }    
                else{
                    if (i != index && this.units[i].rr_prop_year < value){
                        this.errors[`units.${index}.rr_prop_year`] = ['Selected Year must be earlier.'];
                    } else{
                        this.errors[`units.${index}.rr_prop_year`] = [''];
                    }
                }
            }

            //Calculate total cost 
            if(this.ict_item_cost > 0){
                const yearDiff = value - this.units[0].rr_prop_year;
             
                let percentagePerYear = 0.2;
                let initialCost = this.units[0].rr_prop_cost;
                let cost = parseFloat(initialCost.replace(/[₱,]/g, ''));

                for(let i = 0; i < yearDiff; i++){
                    cost = cost + (cost * percentagePerYear);
                }
                this.ict_item_cost = parseFloat(cost);
                this.units[index].rr_prop_cost = this.formatCurrency(cost);

                let total = 0;
                for(let i = 0; i < this.units.length; i++){
                    const unitCost = this.units[i].rr_prop_cost;
                    total = total + parseFloat(unitCost.replace(/[₱,]/g, ''));
                }

                this.totalCost = total;
            }



        },
        // Validate input in proposed deployed units per year in add resource requirements
        handleInput(event, item, err, field, type) {
            item[field] = event.target.value; // Ensure v-model binding
            
            if (type === 'frm') {
                if (field === 'rr_allot_class' || !item[field]) {
                    this.errors[err] = item[field] ? null : ['This field is required.'];
                } else {
                    this.errors[err] = isNaN(item[field]) ? ['This field only accepts numeric values.'] : [''];
                    item[field] = event.target.value.replace(/[^0-9.]/g, '');
                }   
            } else {
                // this.errors_mod[err] = item[field] ? null : ['This field is required.'];
            }
        },
        formatAmount(item, field) {

            if(!item[field]){
                const value = parseFloat(item.replace(/,/g, ''));
                const roundedValue = value.toFixed(2);
                const formattedValue = parseFloat(roundedValue).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                return formattedValue;
            }else{
                const value = parseFloat(item[field].replace(/,/g, ''));
                const roundedValue = value.toFixed(2);
                const formattedValue = parseFloat(roundedValue).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                item[field] = formattedValue;
            }
        },
        changeRRCategory(){
            this.getResourceRequirements(this.rr_category);
        },
        //Get ICT equipment cost
        async getItemCost(id){
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            await axios
            .get("/get-item-cost/" + id)
            .then((res) => {
                const formattedCost = this.formatCurrency(parseFloat(res.data));
                if(this.units.length > 0){
                    
                    let percentagePerYear = 0.2;
                    let cost = parseFloat(res.data);
                    // let unitCosts = ref([]);
                    // let duration = parseInt(this.maxDate.getFullYear()) - parseInt(this.minDate) + 1;
                    // let minDate = parseInt(this.minDate);

                    //create complete list of year with 20% increment per year
                    // for(let i = 0; i < duration; i++){
                    //     const newItem = {year: minDate++, value: cost};
                    //     unitCosts.value.push(newItem);
                    //     cost = cost + (cost * percentagePerYear);
                    // }
               
                    //display cost if input year matched in complete list
                    this.units.forEach((item1,index) => {
                        // const match = unitCosts.value.find(item2 => item2.year === parseInt(item1.rr_prop_year));


                        this.units[index].rr_prop_cost = this.formatCurrency(cost);
                            this.totalCost = this.totalCost + cost;
                            this.ict_item_cost = cost;
                            cost = cost + (cost * percentagePerYear);

                        // if (match) {
                        //     this.units[index].rr_prop_cost = this.formatCurrency(match.value);
                        //     this.totalCost = this.totalCost + match.value;
                        //     this.ict_item_cost = match.value;
                        // } else {
                        //     console.log(`No match found for item: ${item1.rr_prop_year}`);
                        // }
                    });

                }else{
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
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get('/get-agency-offices');
                this.officeOptions = response.data.map(item => ({
                value: item.ofc_id,
                label: item.ofc_name,
                }));
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        },
        async fetchOngoingICTProjOptions(){
            try {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get('/get-ict-projects');
                this.ongoingProjOptions = response.data.map(item => ({
                    value: item.prj_id,
                    label: item.prj_name,
                }));
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        },
        async fetchInfoSysOptions(){
            try {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get('/get-sel-is');
                this.infoSysOptions = response.data.map(item => ({
                    value: item.sys_id,
                    label: item.sys_name,
                }));
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        },
        async fetchDatabaseOptions(){
            try {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get('/get-sel-dbreq');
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
            formData.append('rr_proj_id', this.ict_proj_id);
            formData.append('rr_proj_cat', this.rr_category);
            formData.append('rr_item_name', this.ict_item_name);

            if(this.frmResReq.rr_ict_item){
                formData.append('rr_ict_item', this.frmResReq.rr_ict_item.value);
            }
            if(this.frmResReq.rr_allot_class){
                formData.append('rr_allot_class', this.frmResReq.rr_allot_class.value);
            }
            if(this.frmResReq.rr_office){
                formData.append('rr_office', this.frmResReq.rr_office.value);
            }

            if(this.frmResReq.rr_classification){
                let classificationValue = this.frmResReq.rr_classification.value;
                formData.append('rr_classif', this.frmResReq.rr_classification.value);

                if(this.frmResReq.rr_ongoing_proj){
                formData.append('rr_ongoing_proj', this.frmResReq.rr_ongoing_proj.value);
                }
                if(this.frmResReq.rr_system){
                    formData.append('rr_system', this.frmResReq.rr_system.value);
                }
                if(this.frmResReq.rr_database){
                    formData.append('rr_database', this.frmResReq.rr_database.value);
                }

                let classif_rel = (classificationValue == 1) ? this.frmResReq.rr_ongoing_proj.value : ((classificationValue == 2) ? this.frmResReq.rr_system.value : this.frmResReq.rr_database.value)
                formData.append('rr_classif_rel', classif_rel);
            }
            
            const response = await axios.post('/store-resource-req', formData);
            console.log(response);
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
                    title: 'Resource Requirements successfully saved .',
                    confirmButtonColor: '#0c6bcb',
                }).then(() => {
                    this.closeModal();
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
        //Get resource requirements
        async getResourceRequirements(cat_id){
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            await axios
            .get("/get-resource-req/" +  cat_id)
            .then((res) => {
                this.resources = res.data;
                if(res.data.length == 0){
                    this.res_years = 0;
                    this.res_co_total = 0;
                    this.res_mooe_total = 0;
                    this.res_grand_total = 0;
                }else{
                    if(this.rr_category == 1){
                        Object.entries(res.data).forEach(([category, subCategories]) => {
                            Object.entries(subCategories).forEach(([subCategory, items]) => {
                                Object.entries(items).forEach(([item, office]) => {
                                    office.forEach((row, index) => {
                                        this.res_years = (parseInt(row.end) - parseInt(row.start)) + 1;
                                    });
                                });
                            });
                        });
                    }else{
                        Object.entries(res.data).forEach(([main, categories]) => {
                            Object.entries(categories).forEach(([category, subCategories]) => {
                                Object.entries(subCategories).forEach(([subCategory, items]) => {
                                    Object.entries(items).forEach(([item, office]) => {
                                        office.forEach((row, index) => {
                                            this.res_years = (parseInt(row.end) - parseInt(row.start)) + 1;
                                        });
                                    });
                                });
                            });
                        });
                    }

                    axios
                    .get("/get-res-req-total/" +  cat_id)
                    .then((res) => {

                        this.res_co_total = res.data['co'];
                        this.res_mooe_total = res.data['mooe'];
                        this.res_grand_total = res.data['gtotal'];
                    
                    })
                    .catch((error) => {
                        console.error('Error fetching IS data:', error);
                    });


                } 
            })
            .catch((error) => {
                console.error('Error fetching IS data:', error);
            });
        },
        async editResReq(id){
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            await axios
            .get("/get-res-info/" + id)
            .then((res) => {
                
                    //display data
                    res.data["item"].forEach((row) => {
                        
                        this.frmResReq.rr_id = row.res_id;
                        this.ict_item_name = row.res_name;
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

                        //cotinuing costs
                        const option4 = this.classificationOptions.find(option => option.value === row.res_classif);
                        if (option4) {
                            this.frmResReq.rr_classification = option4;
                        } else {
                            console.warn(`Option not found`);
                        }

                        if (row.res_classif == 1){
                            const option5 = this.ongoingProjOptions.find(option => option.value === row.res_classif_related);
                            if (option5) {
                                this.frmResReq.rr_ongoing_proj = option5;
                            } else {
                                console.warn(`Option not found`);
                            }
                        }else if (row.res_classif == 2){
                            const option5 = this.infoSysOptions.find(option => option.value === row.res_classif_related);
                            if (option5) {
                                this.frmResReq.rr_system = option5;
                            } else {
                                console.warn(`Option not found`);
                            }
                        }else{
                            const option5 = this.infoDbaseOptions.find(option => option.value === row.res_classif_related);
                            if (option5) {
                                this.frmResReq.rr_database = option5;
                            } else {
                                console.warn(`Option not found`);
                            }
                        }
                            
                    });

                    //display list of proposed units per year
                    this.units.splice(0)
                    res.data["units"].forEach((row) => {
                        this.ict_item_cost = row.dst_cost;
                        this.units.push({rr_prop_year: row.dst_year, rr_prop_unit: row.dst_qty, rr_prop_cost: this.formatCurrency(row.dst_cost)});
                        this.totalCost += parseFloat(row.dst_cost);
                        this.ict_item_cost = row.dst_cost;
                    });

                    if(this.rr_category == 1){
                        this.isOpen_add_op = true;
                    }else{
                        this.isOpen_add_cc = true;
                    }

                    this.editMode = true;
            })
            .catch((error) => {
                console.error('Error fetching IS data:', error);
            });
        },
        //Delete resource requirement
        delResReq(){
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
                            const response = axios.delete('/delete-resource-requirement/' + this.frmResReq.rr_id);
                            this.closeModal();
                            this.getResourceRequirements(this.rr_category);
                            console.log('Item deleted:', response.data);
                        } catch (error) {
                            console.error('Error deleting item:', error);
                        }
                    }
                });
        },
        handleChangeClassification(){
            alert(this.frmResReq.rr_classification.value);
        },




        // existing org structure methods
        dropHandler_exist(event) {
            event.preventDefault();
            this.isDragOver_exist = false;

            // handle dropped files
            this.handleFiles_exist(event.dataTransfer.files);

            // handle dropped files
            const droppedFiles_exist = event.dataTransfer.files;

            // if files are dropped, trigger file input change event with the dropped file
            if (droppedFiles_exist.length > 0) {
                this.$refs.fileInput_exist.files = droppedFiles_exist;
                this.errors.file_existing_structure = [''];
            }
        },
        openFileInput_exist() {
            this.$refs.fileInput_exist.click();
        },
        handleFiles_exist(files) {
            if (!files.length) return;
            const reader = new FileReader();
            reader.onload = e => {
                this.image_exist = e.target.result;
            };
            reader.readAsDataURL(files[0]);
        },
        fileSelected_exist(event) {
            this.handleFiles_exist(event.target.files);
            this.errors.file_existing_structure = [''];
        },

        // proposed org structure methods
        dropHandler_proposed(event) {
            event.preventDefault();
            this.isDragOver_proposed = false;
            // handle dropped files
            this.handleFiles_proposed(event.dataTransfer.files);
            // handle dropped files
            const droppedFiles_proposed = event.dataTransfer.files;
            // if files are dropped, trigger file input change event with the dropped file
            if (droppedFiles_proposed.length > 0) {
                this.$refs.fileInput_proposed.files = droppedFiles_proposed;
                this.errors.file_proposed_structure = [''];
            }
        },
        openFileInput_proposed() {
            this.$refs.fileInput_proposed.click();
        },
        handleFiles_proposed(files) {
            if (!files.length) return;
            const reader = new FileReader();
            reader.onload = e => {
                this.image_proposed = e.target.result;
            };
            reader.readAsDataURL(files[0]);
        },
        fileSelected_proposed(event) {
            this.handleFiles_proposed(event.target.files);
            this.errors.file_proposed_structure = [''];
        },

        // placement org structure methods
        dropHandler_placement(event) {
            event.preventDefault();
            this.isDragOver_placement = false;
            // handle dropped files
            this.handleFiles_placement(event.dataTransfer.files);
            // handle dropped files
            const droppedFiles_placement = event.dataTransfer.files;
            // if files are dropped, trigger file input change event with the dropped file
            if (droppedFiles_placement.length > 0) {
                this.$refs.fileInput_placement.files = droppedFiles_placement;
                this.errors.file_placement_structure = [''];
            }
        },
        openFileInput_placement() {
            this.$refs.fileInput_placement.click();
        },
        handleFiles_placement(files) {
            if (!files.length) return;
            const reader = new FileReader();
            reader.onload = e => {
                this.image_placement = e.target.result;
            };
            reader.readAsDataURL(files[0]);
        },
        fileSelected_placement(event) {
            this.handleFiles_placement(event.target.files);
            this.errors.file_placement_structure = [''];
        },

        // delete image file/s
        deleteImage(type) {

            if (type == 'img_exist') {
                this.image_exist = null;
                this.existing_org_structure = "";
                this.$refs.fileInput_exist.value = null;
                this.errors.file_existing_structure = ['This field is required.'];
            } else if (type == 'img_proposed') {
                this.image_proposed = null;
                this.proposed_org_structure = "";
                this.$refs.fileInput_proposed.value = null;
                this.errors.file_proposed_structure = ['This field is required.'];
            } else if (type == 'img_placement') {
                this.image_placement = null;
                this.placement_org_structure = "";
                this.$refs.fileInput_placement.value = null;
                this.errors.file_placement_structure = ['This field is required.'];
            }
        },

        // preview image file/s
        previewImage: function (e) {
            console.log(e.target.value);
            this.form.orgChart = e.target.files[0];
        },

        // save image file/s
        async saveICTStructure() {
            try {
                const formData = new FormData();

                const fileInput_exist = document.getElementById('file_existing_structure');
                const file_exist = fileInput_exist.files[0];
                const fileInput_proposed = document.getElementById('file_proposed_structure');
                const file_proposed = fileInput_proposed.files[0];
                const fileInput_placement = document.getElementById('file_placement_structure');
                const file_placement = fileInput_placement.files[0];

                // append the 3 image files
                formData.append('file_existing_structure', file_exist === undefined ? '' : file_exist);
                formData.append('file_proposed_structure', file_proposed === undefined ? '' : file_proposed);
                formData.append('file_placement_structure', file_placement === undefined ? '' : file_placement);

                const response = await axios.post(
                    '/store-ict-structure', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }
                );

                console.log(response.data);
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
                        title: 'Successfully Saved Agency Profile.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        window.location.reload();
                    });
                }

            } catch (error) {
                // handle network errors or other unexpected errors
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'There was a problem with the form submission.',
                });
                console.error('There was a problem with the fetch operation:', error);
            }
        },

        reset: function () {
            this.deleteImage('img_exist');
            this.deleteImage('img_proposed');
            this.deleteImage('img_placement');
        }
    },
};

</script>