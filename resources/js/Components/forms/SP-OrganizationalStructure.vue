<template>
    <div class="mx-5 p-5 text-gray-700 bg-content border-content" v-disable-all="isDisabled">
        <form @submit.prevent="submit">
            <!-- Human resource -->
            <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-8">
                <p class="font-bold text-black card-title mt-4 ml-5">
                    Human Resources
                </p>
                <hr class="title-hr ml-5" style="height: 3px !important;" />
                <p class="note-lbl mt-4 ml-5">
                    Indicate the total number of employees including those on part-time or full-time basis, regular, contractual, and casual employees and those assigned to regional/extension, provincial, and other offices.
                </p>
                <div class="flex justify-center py-2 px-5">
                    <!-- table -->
                    <table class="w-full border-2 border-collapse border-gray-300">
                        <thead class="border mx-5 text-white bg-sidebar">
                            <!-- columns (head) -->
                            <tr class="border mx-5 p-3 text-white">
                                <td class="mx-5 pl-5 text-white border-white border-r-2 border-b-2">
                                    <b class="uppercase">{{ agn_name }}</b>
                                </td>
                                <td class="mx-5 p-3 text-center text-white border-r-2 border-white">
                                    <b>MALE</b>
                                </td>
                                <td class="mx-5 p-3 text-center text-white border-r-2 border-white">
                                    <b>FEMALE</b>
                                </td>
                                <td class="mx-5 p-3 text-center text-white">
                                    <b>TOTAL</b>
                                </td>
                            </tr>
                        </thead>

                        <tbody>
                            <!-- For the input fields -->
                            <tr>
                                <td class="bg-sidebar border-2 py-3 px-5 text-left text-white font-bold">
                                    NO. OF ACTUAL PLANTILLA POSITIONS
                                </td>
                                <td></td>
                                <td></td>
                                <td class="text-center w-1/6 border-gray-300 border-2 font-bold">
                                    {{  no_actual_plntlla_pstn  }}
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-sidebar border-2 py-3 px-5 text-left text-white font-bold">
                                    FILLED-UP PLANTILLA POSITIONS
                                </td>
                                <!-- Male Filled Up Input -->
                                <td class="text-center w-1/6 border-gray-300 border-2">
                                    <input @input="validateNumber($event, 'male_filled_up')" v-model="formOrgStructure.male_filled_up" :readonly="isDisabled" :class="{'cursor-not-allowed': isDisabled}"
                                        class="male-filled-up-input border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                        placeholder="Number of Employees" @blur="checkAndSaveDraft('org_structure', 'male_filled_up','')">
                                        <p v-if="errors.male_filled_up" class="text-red-500 text-xs mt-1 text-error">{{errors.male_filled_up[0] }}</p>
                                </td>

                                <!-- Female Filled Up Input -->
                                <td class="text-center w-1/6 border-gray-300 border-2">
                                    <input @input="validateNumber($event, 'female_filled_up')"
                                        v-model="formOrgStructure.female_filled_up" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                        class="female-filled-up-input border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                        placeholder="Number of Employees" @blur="checkAndSaveDraft('org_structure', 'female_filled_up','')">
                                        <p v-if="errors.female_filled_up" class="text-red-500 text-xs mt-1 text-error">{{errors.female_filled_up[0] }}</p>
                                </td>

                                <!-- total filled up -->
                                <td id="total-filled-up"
                                    class="py-3 px-5 text-center font-bold align-text-top border-gray-300 border-b-2">{{ totalEmp.totalFilledUpElement }}
                                </td>
                            </tr>

                            <tr>
                                <td class="bg-sidebar border-2 py-3 px-5 text-left text-white font-bold">
                                    CONTRACTUAL
                                </td>
                                <!-- Male Contractual Input -->
                                <td class="text-center w-1/6 border-gray-300 border-2">
                                    <input @input="validateNumber($event, 'male_contractual')"
                                        v-model="formOrgStructure.male_contractual" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                        class="male-contractual-input border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                        placeholder="Number of Employees" @blur="checkAndSaveDraft('org_structure', 'male_contractual','')">
                                        <p v-if="errors.male_contractual" class="text-red-500 text-xs mt-1 text-error">{{errors.male_contractual[0] }}</p>
                                </td>

                                <!-- Female Contractual Input -->
                                <td class="text-center w-1/6 border-gray-300 border-2">
                                    <input @input="validateNumber($event, 'female_contractual')"
                                        v-model="formOrgStructure.female_contractual" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                        class="female-contractual-input border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                        placeholder="Number of Employees" @blur="checkAndSaveDraft('org_structure', 'female_contractual','')">
                                        <p v-if="errors.female_contractual" class="text-red-500 text-xs mt-1 text-error">{{errors.female_contractual[0] }}</p>
                                </td>

                                <!-- total contractual -->
                                <td id="total-contractual"
                                    class="py-3 px-5 text-center font-bold align-text-top border-gray-300 border-b-2">{{ totalEmp.totalContractualElement }}
                                </td>
                            </tr>

                            <tr>
                                <td class="bg-sidebar border-2 py-3 px-5 text-left text-white font-bold">
                                    NON-PERMANENT
                                </td>
                                <!-- Male NonPermanent Input -->
                                <td class="text-center w-1/6 border-gray-300 border-2">
                                    <input @input="validateNumber($event, 'male_non_permanent')"
                                        v-model="formOrgStructure.male_non_permanent" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                        class="male-non-permanent-input border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                        placeholder="Number of Employees" @blur="checkAndSaveDraft('org_structure', 'male_non_permanent','')">
                                        <p v-if="errors.male_non_permanent" class="text-red-500 text-xs mt-1 text-error">{{errors.male_non_permanent[0] }}</p>
                                </td>

                                <!-- Female Filled Up Input -->
                                <td class="text-center w-1/6 border-gray-300 border-2">
                                    <input @input="validateNumber($event, 'female_non_permanent')"
                                        v-model="formOrgStructure.female_non_permanent" :class="{'cursor-not-allowed': isDisabled}" :readonly="isDisabled"
                                        class="female-non-permanent-input border-transparent rounded text-center w-full placeholder-gray-400 placeholder-opacity-75 text-sm"
                                        placeholder="Number of Employees" @blur="checkAndSaveDraft('org_structure', 'female_non_permanent','')">
                                        <p v-if="errors.female_non_permanent" class="text-red-500 text-xs mt-1 text-error">{{errors.female_non_permanent[0] }}</p>
                                </td>

                                <!-- total non-permanent -->
                                <td id="total-non-permanent"
                                    class="py-3 px-5 text-center font-bold align-text-top border-gray-300 border-b-2">{{ totalEmp.totalNonPermanentElement }}
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-sidebar border-2 py-3 px-5 text-white font-bold">
                                    TOTAL NUMBER OF EMPLOYEES
                                </td>
                                <!-- total male -->
                                <td id="total-male"
                                    class="py-3 px-5 text-center font-bold align-text-top border-gray-300 border-r-2 border-b-2">{{ totalEmp.totalMaleElement }}
                                </td>
                                <!-- total female -->
                                <td id="total-female"
                                    class="py-3 px-5 text-center font-bold align-text-top border-gray-300 border-r-2 border-b-2">{{ totalEmp.totalFemaleElement }}
                                </td>
                                <!-- total overall -->
                                <td id="total-employees"
                                    class="py-3 px-5 text-center font-bold align-text-top border-gray-300 border-b-2">{{ totalEmp.totalEmployeesElement }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <p class="text-gray-500 font-semibold text-sm mt-1 ml-6">
                    <font-awesome-icon v-if="autosave_loading.human_resources"
                        color="blue"
                        icon="fa-solid fa-arrows-rotate"
                    /> {{ autosave_loading.human_resources }}

                    <font-awesome-icon v-if="autosave.human_resources"
                        color="blue"
                        icon="fa-solid fa-floppy-disk"
                    /> {{ autosave.human_resources }}
                </p>
                <!-- <p v-if="autosave.autosave_msg_hr" class="text-gray-500 text-sm italic ml-6"><font-awesome-icon color="blue" icon="fa-solid fa-circle-info"/>{{ autosave.autosave_msg_hr }}</p> -->
                <div class="mb-6"></div>
            </div>  
            <!-- Current Annual ICT Budget -->
            <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <p class="font-bold text-black card-title mt-5 ml-5">
                  Current Annual ICT Budget
                </p>
                <hr class="title-hr ml-5" />
                <p class="note-lbl mt-5 ml-5">
                    Indicate the Total Annual ICT Budget for the current fiscal year. Other possible sources of funds should be indicated separately.
                </p>
                <div v-for="(item, index) in budget" :key="index" class="mt-3">
                    <div class="bg-white text-sm">
                        <div class="flex justify-left px-5 gap-5 py-1">
                            <!-- budget fund time -->
                            <input type="hidden" v-model="item.budget_fnd_time"/>
                            <!-- source fund  -->
                            <div class="flex-grow">
                                <span class="flex flex-row label-text">Source of Funds
                                 &nbsp;<span class="text-red-500">*</span></span>
                                <select v-model="item.budget_src_fund" name="budget_src_fund" id="budget_src_fund" :disabled="isDisabled" :class="{'cursor-not-allowed': isDisabled}"
                                    class="border-gray-300 block w-full shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] rounded-md"
                                    @change="handleInput($event, item, `budget.${index}.budget_src_fund`, 'budget_src_fund','frm'), checkAndSaveDraft('ict_budget', 'budget_src_fund', `budget.${index}.budget_src_fund`)">
                                    <option v-for="(fund, fundIndex) in fundSourcesArray" :key="fundIndex" :value="fund.fnd_id">
                                        {{ fund.fnd_name }}
                                    </option>
                                </select>
                                <p v-if="errors[`budget.${index}.budget_src_fund`]" class="text-red-500 text-sm mt-1 text-error">
                                    {{ errors[`budget.${index}.budget_src_fund`][0] }} </p>
                            </div>
                            <!-- amount -->
                            <div class="flex-grow">
                                <span class="flex flex-row label-text">Amount
                                 &nbsp;<span class="text-red-500">*</span></span>
                                <TextInput v-model="item.budget_amount" :disabled="isDisabled" :class="{'cursor-not-allowed': isDisabled}"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] border-gray-300 bg-white block w-full rounded-md"
                                    id="budget_amount"  placeholder="Amount in Peso (₱)" @input="handleInput($event, item, `budget.${index}.budget_amount`, 'budget_amount','frm')" @blur="formatAmount(item, 'budget_amount', index), checkAndSaveDraft('ict_budget','budget_amount', `budget.${index}.budget_amount`)"/>
                                <p v-if="errors[`budget.${index}.budget_amount`]" class="text-red-500 text-sm mt-1 text-error">
                                    {{ errors[`budget.${index}.budget_amount`][0] }} </p>
                            </div>
                            <!-- Button add and minus -->
                            <div class="mt-4" v-if="index === budget.length - 1">
                                    <font-awesome-icon icon="fa-solid fa-circle-plus" 
                                    :class="['text-xl mt-4', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                               style="color: #0B6687"
                                    @click="!isDisabled && addRowBudget(index)" />
                            </div>
                            <div class="mt-4" v-if="index < budget.length - 1">
                                <font-awesome-icon icon="fa-solid fa-circle-minus" 
                                :class="['text-xl mt-4', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                               style="color: #0B6687"
                                    @click="!isDisabled && removeRow(index, item.budget_fnd_time,'budget')" />
                            </div>
                        </div>
                    </div>
                </div>
                
                <p class="text-gray-500 font-semibold text-sm mt-1 ml-6">
                    <font-awesome-icon v-if="autosave_loading.budget"
                        color="blue"
                        icon="fa-solid fa-arrows-rotate"
                    /> {{ autosave_loading.budget }}

                    <font-awesome-icon v-if="autosave.budget"
                        color="blue"
                        icon="fa-solid fa-floppy-disk"
                    /> {{ autosave.budget }}
                </p>
                <!-- <p v-if="autosave.autosave_msg_budget" class="text-gray-500 text-sm italic ml-6 mt-1"><font-awesome-icon color="blue" icon="fa-solid fa-circle-info"/>{{ autosave.autosave_msg_budget }}</p> -->
                <div class="mb-6"></div>
            </div>
            <!-- Present ICT Situation -->
            <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <p class="font-bold text-black card-title mt-5 ml-5">
                    Present ICT Situation (Strategic Challenges)
                </p>
                <hr class="title-hr ml-5" />
                <p class="note-lbl mt-5 ml-5">
                    Briefly describe in narrative form the current level of computerization of the agency in terms of: <b>(1) mission critical/frontline services</b>, 
                    <b>(2) office automation</b>, and <b>(3) web presence</b>. Agency should be able to assess the extent of ICT use with-
                    in the organization, indicate percentage (%) of computer literacy, and computer ratio/density. The narrative description presents the macro 
                    view of business operations and ICT situation e.g inter-agency applications, interoperability, standards, etc.
                </p>
                <!-- text editor -->
                <div class="px-5 static mt-4">
                    <TextEditor v-model="formOrgStructure.present_ict_situation" @update:modelValue="getValue" class="w-full" :readonly="isDisabled" id="textEditorReadOnly" @mouseleave="checkAndSaveDraft('org_structure', 'present_ict_situation','')"></TextEditor> 
                    <p v-if="errors.present_ict_situation" class="text-red-500 text-sm mt-1 text-error">{{errors.present_ict_situation[0] }}</p>
                </div>
                
                <p class="text-gray-500 font-semibold text-sm mt-1 ml-6">
                    <font-awesome-icon v-if="autosave_loading.situation"
                        color="blue"
                        icon="fa-solid fa-arrows-rotate"
                    /> {{ autosave_loading.situation }}

                    <font-awesome-icon v-if="autosave.situation"
                        color="blue"
                        icon="fa-solid fa-floppy-disk"
                    /> {{ autosave.situation }}
                </p>
                <!-- <p v-if="autosave.autosave_msg_pis" class="text-gray-500 text-sm italic ml-6"><font-awesome-icon color="blue" icon="fa-solid fa-circle-info"/>{{ autosave.autosave_msg_pis }}</p> -->
                <div class="mb-6"></div>
            </div>  
             <!-- Strategic Concerns for ICt Use -->
             <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <div class="flex items-center justify-between">
                    <!-- Text -->
                    <p class="font-bold text-black card-title mt-5 ml-5">
                        Strategic Concerns for ICT Use
                    </p>
                    <!-- Button -->
                    <div class="flex items-center">
                        <!-- Input Box -->
                        <!-- <input @input="mfoTable.search(searchInput)" v-if="showSearchInput" type="text" v-model="searchInput" placeholder="Search..." class="never-disable mt-4 mr-1 border border-gray-400 rounded px-3 py-1 transition-width duration-300 search-input" />
                        <font-awesome-icon icon="fa-solid fa-magnifying-glass" color="#0C6787" class="text-xl mt-4 mr-3" @click="toggleExpanded('is')"/> -->
                        <button type="button" @click="openModal(true)" :disabled="isDisabled"
                        :class="{'cursor-not-allowed': isDisabled}"  class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4 ml-auto">
                            <font-awesome-icon icon="fa-solid fa-plus pr" color="#ffffff" /> Add New
                        </button>
                    </div>
                </div>
                <hr class="title-hr ml-5" style="margin-top:-6px; height: 3px !important" />
                <div class="m-4 max-h-[500px] overflow-y-auto" v-infinite-scroll="mfoTable.loadMore">
                    <table class="w-full border-2 border-collapse border-gray-300 mt-6">
                        <thead class="border bg-container">
                            <!-- columns (head) -->
                            <tr class="border mx-5 p-3 text-white">
                                <td class="mx-5 py-2 pl-5 border-r-2 border-white thead-title text-left">
                                    <div class="flex items-center justify-left">
                                        <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="mfoTable.sortColumn('mfo_desc')">
                                            <!-- Render both up and down arrows -->
                                            <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                            <span class="hover:text-gray-500">▼</span>
                                        </div>
                                        <div class="text-left">MAJOR FINAL OUTPUT (MFO)</div>
                                    </div>
                                </td>
                                <td class="mx-5 py-2 border-r-2 border-white thead-title text-center">
                                    CRITICAL MANAGEMENT / OPERATING / BUSINESS SYSTEMS
                                </td>
                                <td class="mx-5 py-2 border-r-2 border-white thead-title text-center">
                                    PROBLEMS
                                </td>
                                <td class="mx-5 py-2 border-r-2 border-white thead-title text-center">
                                    INTENDED USE OF ICT
                                </td>
                            </tr>
                        </thead>
                        <template v-if="mfoTable.data.value.length > 0">
                            <tbody class="text-sm">
                                <tr v-for="row in mfoTable.data.value" :key="row.mfo_id" @click="edit_strat_con(row.mfo_id, row.mfo_desc, row.ops_id, row.ops_desc)"
                                    class="border mx-5 text-left odd:white even:bg-gray-100 hover:bg-gray-200 italic">
                                    <td class="border px-4 py-2 align-text-top">
                                        {{ row.mfo_desc }}
                                    </td>
                                    <td class="border px-4 py-2 align-text-top">
                                        {{ row.ops_desc }}
                                    </td>
                                    <td class="border px-4 py-2 align-text-top">
                                        <ul>
                                            <li class="li-blt" v-for="item1 in row.con_desc.split('|')">{{ item1 }}</li>
                                        </ul>
                                    </td>
                                    <td class="border px-4 py-2 align-text-top">
                                        <ul>
                                            <li class="li-blt" v-for="item2 in row.use_desc.split('|')"><label v-html="formatText(item2)"></label></li>
                                        </ul>
                                    </td>
                                </tr>
                            </tbody>
                        </template>
                        <template v-else-if="mfoTable.checker.value == true && mfoTable.loading_stat.value != ''">
                            <tr>
                                <td colspan="4"
                                    class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                    Loading data...</td>
                            </tr>
                        </template>
                        <template v-else-if="mfoTable.checker.value == false">
                            <tr>
                                <td colspan="4"
                                    class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                    No data to display.</td>
                            </tr>
                        </template>
                    </table>
                </div>
                <p class="text-center text-sm" v-if="showNoRecord">***No record/s found***</p>
                <div class="mb-6"></div>
            </div>  

            <div class="flex flex-row justify-end mt-12">
                <div class="flex flex-row gap-3">
                    <!-- Save button -->
                    <button type="button"
                        class="disabled:cursor-not-allowed inline-flex items-center px-10 py-3 bg-white border border-black rounded-lg font-semibold text-sm text-black capitalize hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150"
                        @click="saveOrgStructure" :disabled="isDisabled" :class="{'cursor-not-allowed': isDisabled}">
                        Save
                    </button>
                </div>
            </div>
        </form>

        <!-- modal -->
        <Modal :show="isOpen">
            <div class="rounded-pnl sm\:max-w-4xl overflow-auto" v-disable-all="isDisabled">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                            Strategic Concerns for ICT Use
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
                            <span class="flex flex-row label-text">Major Final Output (MFO) / Organizational Outcome</span>
                            <p class="note-lbl mt-2">
                                List each MFO which can be enhanced or facilitated by the adoption of ICT in case the MFO approved by DBM is too broad
                            </p>
                                <v-select :clearable="false" :disabled="isDisabled" single taggable push-tags @update:modelValue="checkSelectedValue" class="my-1 block border-gray-400 w-full rounded-md" v-model="major_final_output" :options="MFOsArray"
                                    label="mfo_desc" placeholder="Select MFO"></v-select>
                                <p v-if="errors_mod.major_final_output" class="text-red-500 text-sm text-error">{{ errors_mod.major_final_output[0] }}</p>
                        </div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text">Critical Management / Operating / Business Systems</span>
                            <p class="note-lbl mt-2">
                                Describe the actual business operations/activities performed by the organization in relation to MFO
                            </p>
                            <TextAreaInput id="critical_mngt" rows="4" type="text" class="mt-1 block w-full border-1 border-gray-400 bxs-none rounded-md"
                                v-model="critical_mngt" @input="onInputChange($event, 'critical_mngt','mod')"/>
                                <p v-if="errors_mod.critical_mngt" class="text-red-500 text-sm text-error">{{ errors_mod.critical_mngt[0] }}</p>
                        </div>
                        <div class="mt-6 mx-2">
                            <div class="flex space-x-4">
                                <div class="flex-1 ml-4">
                                    <span class="flex flex-row label-text mb-1">Problems</span>
                                    <p class="text-xs text-gray-500 mb-1">Refer to the barriers/obstacles that hinder or cause delay in the 
                                        performance of the business operations/activities identified</p>
                                </div>
                                <div class="flex-1">
                                    <span class="flex flex-row label-text mb-1">Intended Use of ICT</span>
                                    <p class="text-xs text-gray-500 mb-1">Indicate the intended ICT solution to address the problems cited</p>
                                </div>
                                <div class="w-7"></div>
                            </div>
                            <div v-for="(item, index) in ict_use" :key="index" class="mt-1">
                                <div class="flex space-x-4 mt-2">
                                    <input type="hidden" v-model="item.con_id" readonly/>
                                    <input type="hidden" v-model="item.int_time" readonly/>
                                    <div class="flex-1">
                                        <TextAreaInput id="problem" rows="4" type="text" class="mt-1 block w-full border-1 border-gray-400 bxs-none rounded-md"
                                        v-model="item.problem"  @input="handleInput($event, item, `ict_use.${index}.problem`, 'problem','mod')"/>
                                        <p v-if="errors_mod[`ict_use.${index}.problem`]" class="text-red-500 text-sm mt-1 text-error">
                                        {{ errors_mod[`ict_use.${index}.problem`][0] }} </p>
                                    </div>
                                    <div class="flex-1">
                                        <TextAreaInput id="intended" rows="4" type="text" class="mt-1 block w-full border-1 border-gray-400 bxs-none rounded-md"
                                        v-model="item.intended"  @input="handleInput($event, item, `ict_use.${index}.intended`, 'intended', 'mod')"/>
                                        <p v-if="errors_mod[`ict_use.${index}.intended`]" class="text-red-500 text-sm mt-1 text-error">
                                        {{ errors_mod[`ict_use.${index}.intended`][0] }} </p>
                                    </div>
                                    <div class="w-7 flex items-center justify-left h-auto">
                                        <!-- Button add and minus -->
                                        <div v-if="index === ict_use.length - 1">
                                            <font-awesome-icon icon="fa-solid fa-circle-plus"
                                                :class="['text-xl', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                               style="color: #0B6687"
                                                @click="!isDisabled && addICT_Use(index)" />
                                        </div>
                                        <div v-if="index < ict_use.length - 1">
                                            <font-awesome-icon icon="fa-solid fa-circle-minus"
                                                :class="['text-xl', {'cursor-pointer': !isDisabled, 'cursor-not-allowed': isDisabled}]"
                                               style="color: #0B6687"
                                                @click="!isDisabled && removeICT_Use(index, item.con_id, 'ict_use')" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div v-show="!editMode">
                                <SecondaryButton class="border-btn text-base no_spacing never-disable" @click="closeModal()">Cancel</SecondaryButton>
                            </div>
                            <div class="flex flex-row gap-1" v-show="editMode">
                                <SecondaryButton class="border-btn text-base no_spacing"
                                    @click="delRecord('strat-concern')">
                                    Delete
                                </SecondaryButton>
                            </div>
                            <PrimaryButton type="button" class="bg-sidebar text-base no_spacing"
                                @click="saveStratConcerns">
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
import { reactive, toRefs, ref, inject } from 'vue';
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import TextInput from "../TextInput.vue";
import TextEditor from "../TextEditor.vue";
import Modal from "../Modal.vue";
import axios from "axios";
import Swal from "sweetalert2";
import VueSelect from "vue-select";

import { mapGetters, mapState } from 'vuex';

import { vInfiniteScroll } from '@vueuse/components';
import { useTableData } from "../composables/tables.js";
import { errorMessages } from "vue/compiler-sfc";

import { toRaw } from 'vue';

export default {
    directives: {
        'infinite-scroll': vInfiniteScroll
    },
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        TextEditor,
        Modal,
        'v-select': VueSelect,
    },
    mixins: [disableMixin],
    props: ["data", "errors", "title"],
    data() {
        return {
            //modal
            isOpen: false,
            editMode: false,
            ssp_id: 0,
            agn_name: "",
            no_actual_plntlla_pstn: 0,
            formOrgStructure: {
                male_filled_up: '',
                female_filled_up: '',
                male_contractual: '',
                female_contractual: '',
                male_non_permanent: '',
                female_non_permanent: '',
                present_ict_situation: '',
            },
            //Total HR employees
            totalEmp : {
                totalFilledUpElement: '',
                totalContractualElement: '',
                totalNonPermanentElement: '',
                totalMaleElement: '',
                totalFemaleElement: '',
                totalEmployeesElement: '',
            },
            //strat concerns modal
            mfo_id: 0,
            ops_id: 0,
            major_final_output: "",
            critical_mngt: "",
            //pagination and arrays
            tableData: [],
            showNoRecord: false,
            sortBy: '', 
            showSearchInput: false,
            searchInput: '',
            sortDir: 'asc',
            MFOsArray: [],
            fundSourcesArray: [], // Array of fund sources
            isLoading: true,

            //selected calendar year
            startCY: null,
            endCY: null,

            //selected agency for admin account
            initialAgencyID: 0,

            //MFO Modal form
            errors: {},
            errors_mod: {},
            autosave: {}, //Successfully saved draft as of current date & time
            autosave_loading: {}, //Saving label
            //Current Annual ICT Budget
            budget: reactive([{ budget_fnd_time: "", budget_src_fund: "", budget_amount: "" }]),
            //Strategic Concerns for ICT Use
            ict_use: reactive([{ con_id: 0, int_time: "", problem: "", intended: "" }]),

            initialField: {
                male_filled_up: "",
                female_filled_up: "",
                male_contractual: "",
                female_contractual: "",
                male_non_permanent: "",
                female_non_permanent: "",
                present_ict_situation: "",
            },

            initialValue_budget: reactive([{ budget_fnd_time: "", budget_src_fund: "", budget_amount: "" }]),
            statusStage:'',
            mfoTableCombined : [],
            revisionsCopy : [],
            selectedVer: 0,
        };
    },

    setup() {
        const mfo_ssp_id = ref(0);
        const mfo_start = ref(0);
        const mfo_end = ref(0);
        const mfoTableInitial = null;
        //const version = ref(0);
        const mfoTable  = useTableData(`/get-strat-concerns/${mfo_ssp_id.value}/${mfo_start.value}/${mfo_end.value}`, 'mfo_desc');
        // const mfoTableInitial  = useTableData(`/get-strat-concerns/${mfo_ssp_id.value}/${mfo_start.value}/${mfo_end.value}`, 'mfo_desc');
        return {
            mfoTable
        };
    },

    computed: {
        //listen to year & agency changes from the side menu
        ...mapGetters('year', ['startYear', 'endYear']),
        ...mapGetters('agency', ['agencyID']),
        ...mapGetters('sel_version', ['selectedVersion']),
        // listen to changes in revision data and revision number
        ...mapGetters('revision_data', ['allRevisions','revisions', 'isspStatus']),
    },

    _methods: {
        formatDateTime(dateTimeString) {
            const date = new Date(dateTimeString);

            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, "0");
            const day = String(date.getDate()).padStart(2, "0");
            const hours = String(date.getHours()).padStart(2, "0");
            const minutes = String(date.getMinutes()).padStart(2, "0");
            const seconds = String(date.getSeconds()).padStart(2, "0");

            return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
        },
        handleRevisionsUpdate(newRevisions) {
            // Handle the updated revisions data here
            console.log("Handling revisions update:", newRevisions);
            console.log("this.revisionsCopy:", this.revisionsCopy);
            // console.log("Handling revision number:", this.revNo);
            // console.log('budget: ', this.budget);
            
            if (newRevisions && typeof newRevisions === "object") {
                const firstKey = Object.keys(newRevisions)[0];
                const revisionsArray = newRevisions[firstKey]; // Get the corresponding array

                const fieldMappings = {
                    "ssp_prmnt_male": "male_filled_up",
                    "ssp_prmnt_female": "female_filled_up",
                    "ssp_cos_male": "male_contractual",
                    "ssp_cos_female": "female_contractual",
                    "ssp_nprmnt_male": "male_non_permanent",
                    "ssp_nprmnt_female": "female_non_permanent",
                    "ssp_ict_situation": "present_ict_situation",
                };


                revisionsArray.forEach(revision => {
                    // Directly get the corresponding field
                    const targetField = fieldMappings[revision.log_mod_field];

                    if (targetField) { // Ensure mapping exists
                        // display human resources data
                        this.formOrgStructure[targetField] = revision.log_new_value;

                        // Get total numbers of Employees
                        const totalFilledUp = parseInt(this.formOrgStructure.male_filled_up) + parseInt(this.formOrgStructure.female_filled_up);
                        const totalCOS = parseInt(this.formOrgStructure.male_contractual) + parseInt(this.formOrgStructure.female_contractual);
                        const totalNonPmnt = parseInt(this.formOrgStructure.male_non_permanent) + parseInt(this.formOrgStructure.female_non_permanent);
                        const totalMale = parseInt(this.formOrgStructure.male_filled_up) + parseInt(this.formOrgStructure.male_contractual) + parseInt(this.formOrgStructure.male_non_permanent);
                        const totalFemale = parseInt(this.formOrgStructure.female_filled_up) + parseInt(this.formOrgStructure.female_contractual) + parseInt(this.formOrgStructure.female_non_permanent);
                        const totalEmployees = totalMale + totalFemale;
                        this.totalEmp = {
                            totalFilledUpElement: totalFilledUp >= 0 ? totalFilledUp : '',
                            totalContractualElement: totalCOS >= 0 ? totalCOS : '',
                            totalNonPermanentElement: totalNonPmnt >= 0 ? totalNonPmnt : '',
                            totalMaleElement: totalMale >= 0 ? totalMale : '',
                            totalFemaleElement: totalFemale >= 0 ? totalFemale : '',
                            totalEmployeesElement: totalEmployees >= 0 ? totalEmployees : '',
                        };

                    }
                });

                // this.budget = this.initialValue_budget; // Reset budget to initial value
                // // console.log("🚀 ~ handleRevisionsUpdate ~ initialValue_budget:", this.initialValue_budget)
                
                // this.budget.forEach((item) => {
                //     let revisionArr = revisionsArray.find((revision) => revision.log_mod_id === item.budget_fnd_time && revision.log_action.includes('Updated'));
                    
                //     if (revisionArr) {
                //         if(revisionArr.log_mod_field == 'fnd_amount'){
                //             item.budget_amount = revisionArr.log_new_value; // Update amount
                //         }
                        
                //         if(revisionArr.log_mod_field == 'fnd_source'){
                //             item.src_fund = revisionArr.log_new_value; // Update fund source
                //         }

                //     }
           
                // });
                
                // this.budget =  this.budget.filter(item =>
                //     revisionsArray.some(revision => revision.log_mod_id === item.budget_fnd_time)
                // );

                // display existing permanent
                const filteredData = this.initialValue_budget.filter(item =>
                    // this.revisionsCopy.some(revision => revision.log_mod_id == item.budget_fnd_time && revision.log_action.includes('Added Fund Source') && revision.log_ssp_revision <= this.selectedVer)
                    this.revisionsCopy.some(revision => revision.log_mod_id == item.budget_fnd_time && revision.log_ssp_revision <= this.selectedVer)
                );
                // console.log("🚀 ~ handleRevisionsUpdate ~ filteredData:", filteredData)

                const rawData =  JSON.parse(JSON.stringify(toRaw(filteredData)));
                console.log("🚀 ~ handleRevisionsUpdate ~ rawData:", rawData)

                rawData.forEach((item) => {
                    let revisionArrSource = this.revisionsCopy.find((revision) => revision.log_mod_id == item.budget_fnd_time && revision.log_action.includes('Updated') && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'fnd_source');
                    let revisionArrAmount = this.revisionsCopy.find((revision) => revision.log_mod_id == item.budget_fnd_time && revision.log_action.includes('Updated') && revision.log_ssp_revision == this.selectedVer && revision.log_mod_field == 'fnd_amount');
              
                    if (revisionArrSource) {  
                        item.budget_src_fund = revisionArrSource.log_new_value; // Update amount
                    }  

                    if (revisionArrAmount) {  
                        item.src_fund = revisionArrAmount.log_new_value; // Update source fund
                    }  

                });
                
                this.budget = rawData;

                // display table data in strategic concerns for ict use
                const filteredMfo = this.mfoTableInitial.filter(item =>
                    this.revisionsCopy.some(revision => revision.log_mod_id == item.mfo_id && revision.log_action.includes('Added Strategic Concern') && revision.log_ssp_revision <= this.selectedVer)
                );

                this.mfoTable.data.value = filteredMfo;

            } else {
                console.error("newRevisions is null or undefined!", newRevisions);
            }
        },
        getCSRFToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        },
        filteredData() {
            if (!this.searchInput) {
                return this.paginatedData;
            } else {
                const searchLower = this.searchInput.toLowerCase();
                const filteredData = this.tableData.filter(row => row.mfo_desc.toLowerCase().includes(searchLower) ||
                    row.ops_desc.toLowerCase().includes(searchLower) ||
                    row.con_desc.toLowerCase().includes(searchLower) ||
                    row.use_desc.toLowerCase().includes(searchLower)
                );

                // Calculate pagination for the filtered data
                // return filteredData.slice(startIndex, endIndex);
                return filteredData;
            }
        },
        toggleExpanded() {
            this.showSearchInput = !this.showSearchInput;
            if (!this.showSearchInput) {
                this.searchInput = ''; // Clear search input when hiding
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
                // Convert non-string values to strings for safe comparison
                if (typeof aValue !== 'string') {
                    aValue = String(aValue);
                }
                if (typeof bValue !== 'string') {
                    bValue = String(bValue);
                }
                return this.sortDir === 'asc' ? aValue.localeCompare(bValue) : bValue.localeCompare(aValue);
            });
        },
        checkSelectedValue(value) {
            if (value !== null && value !== 'null' && value !== '') {
                //if (value !== null || value !== 'null') {
                //value = value.mfo_desc; 
                this.major_final_output = value;
                this.errors_mod.major_final_output = [''];
            } else {
                this.major_final_output = '';
                this.errors_mod.major_final_output = ['This field is required.'];
            }
        },
        triggerSearch() {
            this.filteredData();
            this.showNoRecord = this.filteredData().length === 0;
        },
        formatAmount(item, field, index) {
            const value = parseFloat(item[field].replace(/,/g, ''));
            const roundedValue = value.toFixed(2);
            const formattedValue = parseFloat(roundedValue).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            item[field] = isNaN(value) ? '' : formattedValue;
            this.errors[`budget.${index}.budget_amount`] = isNaN(value) ? ['This field is required.'] : [''];
        },
        hasStratConcernType(rows, type) {
            return rows.some((row) => row.strat_concern_type === type);
        },
        getRowsByStratConcernType(rows, type) {
            return rows.filter((row) => row.strat_concern_type === type);
        },
        //Get Oranizational Structure data
        async getOrgStructureData() {
            try {
                this.isLoading = true;
                let start, end;
                if (this.startYear > 0 && this.endYear > 0) { //dynamic year value
                    start = this.startYear;
                    end = this.endYear;
                } else if (this.startCY > 0 && this.endCY > 0) { // initial year value if any
                    start = this.startCY;
                    end = this.endCY;
                } else {
                    start = new Date().getFullYear();
                    end = new Date().getFullYear();
                }
                //check if initial or dynamic agency id variables has value
                let agency = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
                //validation to check for editable fields
                console.log(start, end, agency);
                this.fetchUserData(agency, start, end);
                await axios
                    .get("/get-org-structure/" + start + "/" + end + "/" + agency)
                    .then((res) => {
                        //this.tableData = res.data;
                        this.agn_name = res.data.agn_name,
                            this.no_actual_plntlla_pstn = res.data.agn_plantilla,
                            this.ssp_id = res.data.ssp_id ?? 0,
                            this.formOrgStructure = {
                                male_filled_up: res.data.ssp_prmnt_male > 0 ? res.data.ssp_prmnt_male : '',
                                female_filled_up: res.data.ssp_prmnt_female > 0 ? res.data.ssp_prmnt_female : '',
                                male_contractual: res.data.ssp_cos_male > 0 ? res.data.ssp_cos_male : '',
                                female_contractual: res.data.ssp_cos_female > 0 ? res.data.ssp_cos_female : '',
                                male_non_permanent: res.data.ssp_nprmnt_male > 0 ? res.data.ssp_nprmnt_male : '',
                                female_non_permanent: res.data.ssp_nprmnt_female > 0 ? res.data.ssp_nprmnt_female : '',
                                present_ict_situation: res.data.ssp_ict_situation != null ? res.data.ssp_ict_situation : '',
                            };

                        //load Strategic Concerns for ICT Use records (MFOs)
                        this.mfoTable.changeRoute("/get-strat-concerns/" + this.ssp_id + "/" + start + "/" + end);
                        this.fetchBudgetData(this.ssp_id + "-" + start + "-" + end);
                        this.loadMFOs();
                        //assign fetched values to initial values
                        this.initialField = {
                            male_filled_up: this.formOrgStructure.male_filled_up,
                            female_filled_up: this.formOrgStructure.oc_no_prov_offices,
                            male_contractual: this.formOrgStructure.male_contractual,
                            female_contractual: this.formOrgStructure.female_contractual,
                            male_non_permanent: this.formOrgStructure.male_non_permanent,
                            female_non_permanent: this.formOrgStructure.female_non_permanent,
                            present_ict_situation: this.formOrgStructure.present_ict_situation,
                        };
                        //Get total numbers of Employees
                        const totalFilledUp = this.formOrgStructure.male_filled_up + this.formOrgStructure.female_filled_up;
                        const totalCOS = this.formOrgStructure.male_contractual + this.formOrgStructure.female_contractual;
                        const totalNonPmnt = this.formOrgStructure.male_non_permanent + this.formOrgStructure.female_non_permanent;
                        const totalMale = this.formOrgStructure.male_filled_up + this.formOrgStructure.male_contractual + this.formOrgStructure.male_non_permanent;
                        const totalFemale = this.formOrgStructure.female_filled_up + this.formOrgStructure.female_contractual + this.formOrgStructure.female_non_permanent;
                        const totalEmployees = totalMale + totalFemale;
                        this.totalEmp = {
                            totalFilledUpElement: totalFilledUp >= 0 ? totalFilledUp : '',
                            totalContractualElement: totalCOS >= 0 ? totalCOS : '',
                            totalNonPermanentElement: totalNonPmnt >= 0 ? totalNonPmnt : '',
                            totalMaleElement: totalMale >= 0 ? totalMale : '',
                            totalFemaleElement: totalFemale >= 0 ? totalFemale : '',
                            totalEmployeesElement: totalEmployees >= 0 ? totalEmployees : '',
                        };
                        this.errors = {};

                        setTimeout(() => {
                            this.mfoTableInitial = JSON.parse(JSON.stringify(toRaw(this.mfoTable.data.value)));
                            // console.log("🚀 ~ .then ~ getMfo:", this.mfoTableInitial);
                        }, 1000);
                    })
                    .catch();
            } catch (error) {
                console.error('There was a problem with the fetch operation:', error);
            } finally {
                this.isLoading = false;
            }
        },
        //call autosave data per field
        checkAndSaveDraft(module, field, err) {

            if(this.statusStage == 2 || this.statusStage == 5){
                return;
            }

            // Check if the value has changed
            if (module === 'ict_budget') {
                // Iterate through each item in the budget array and compare it to initialValue_budget
                const isChanged = this.budget.some((newItem, index) => {
                    const initialItem = this.initialValue_budget[index];
                    // Ensure that both newItem and initialItem exist
                    if (!newItem) {
                        return false; // Skip if either is undefined
                    }

                    // Check if any field is empty or undefined before checking for changes
                    if (!newItem.budget_src_fund ||
                        !newItem.budget_amount ||
                        newItem.budget_src_fund === "" ||
                        newItem.budget_amount === "") {
                        console.log('Cannot save as draft: Some fields are empty or undefined.');
                        return false; // Skip the save action if any field is empty or undefined
                    }

                    // Check for duplicate budget_src_fund in the entire budget array
                    const isDuplicate = this.budget.some((otherItem, otherIndex) => {
                        return (
                            otherIndex !== index && // Don't compare to itself
                            otherItem.budget_src_fund === newItem.budget_src_fund // Same src_fund value
                        );
                    });

                    if (isDuplicate && field == 'budget_src_fund') {
                        console.log(`Cannot save as draft: Duplicate budget_src_fund found: ${newItem.budget_src_fund}`);
                        this.errors[err] = ['This source of funds has already been selected.'];
                        return false; // Skip the save action if there's a duplicate
                    }

                    // Compare field by field. We check if the user updated any of the fields.
                    switch (field) {
                        case 'budget_fnd_time':
                            return newItem.budget_fnd_time !== initialItem.budget_fnd_time;
                        case 'budget_src_fund':
                            return newItem.budget_src_fund !== initialItem.budget_src_fund;
                        case 'budget_amount':
                            return newItem.budget_amount !== initialItem.budget_amount;
                        default:
                            // If no field is specified, check all fields
                            return newItem.budget_fnd_time !== initialItem.budget_fnd_time ||
                                newItem.budget_src_fund !== initialItem.budget_src_fund ||
                                newItem.budget_amount !== initialItem.budget_amount;
                    }
                });

                if (isChanged) {
                    this.saveAsDraft(module, field, this.budget);
                    this.errors[err] = [''];
                }
            } else {
                const newValue = this.formOrgStructure[field];
                if (newValue !== this.initialField[field]) {
                    // If the value has changed, save the draft
                    this.saveAsDraft(module, field, newValue);
                } else {
                    // this.autosave = false;
                    this.autosave_loading = { ...this.autosave_loading, [field]: '' };
                    this.autosave = { ...this.autosave, [field]: '' };
                }
            }
        },
        async saveAsDraft(module, field, updatedValue) {

            // display saving label
            let autosave_field = field;

            if (autosave_field == 'budget_amount' || autosave_field == 'budget_src_fund') {
                autosave_field = 'budget';
            } else if (autosave_field == 'present_ict_situation') {
                autosave_field = 'situation';
            } else {
                autosave_field = 'human_resources';
            }
            this.autosave_loading = { ...this.autosave_loading, [autosave_field]: 'Saving...' };
            this.autosave = { ...this.autosave, [autosave_field]: '' };

            let agencyID = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
            const startYear = (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY : new Date().getFullYear();
            const endYear = (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY : new Date().getFullYear();
            const formData = new FormData();
            formData.append('agencyID', agencyID);
            formData.append('sspID', this.ssp_id);
            formData.append('module', module);
            formData.append('field', field);
            formData.append('startYear', startYear);
            formData.append('endYear', endYear);
            // Append budget data
            if (module == 'ict_budget') {
                this.budget.forEach((budgetItem, index) => {
                    for (const key in budgetItem) {
                        if (budgetItem.hasOwnProperty(key)) {
                            formData.append(`budget[${index}][${key}]`, budgetItem[key]);
                        }
                    }
                });
            } else {
                formData.append('updatedValue', updatedValue);
            }

            const response = await axios.post('/save-as-draft-org-structure', formData, {
                headers: {
                    "X-CSRF-TOKEN": this.getCSRFToken(),
                }
            });

            console.log(response.data['updatedField']);
            // this.autosave = response.data['updatedField'];
            this.ssp_id = response.data['sspID'];

            this.handleAutoSave(autosave_field);

            //Set the initial value to the latest one
            if (module == 'ict_budget') {
                this.fetchBudgetData(this.ssp_id + "-" + startYear + "-" + endYear);
            } else {
                this.initialField[field] = this.formOrgStructure[field];
            }
        },
        handleAutoSave(autosave_field) {
            // display saved label and hide loading label
            setTimeout(() => {
                // this.autosave_message = response.data;
                this.autosave_loading = { ...this.autosave_loading, [autosave_field]: '' };
                this.autosave = { ...this.autosave, [autosave_field]: 'Saved.' };
            }, 3000);

            // hide saved label
            setTimeout(() => {
                // this.autosave = false;
                this.autosave = { ...this.autosave, [autosave_field]: '' };
            }, 7000);
        },
        validateValue(value) {
            if (value !== null || value !== 'undefined') {
                return value;
            } else {
                return '';
            }
        },
        formatText(val) {
            const formattedUseDesc = val.replace(/\r\n/g, '<br>').replace(/\n/g, '<br>');
            return formattedUseDesc;
        },
        //Get ICT Budget
        fetchBudgetData: function (data) {
            axios
                .get("/get-ict-budget/" + data)
                .then((res) => {
                    if (res.data.length > 0) {
                        this.budget.splice(0); // Clear existing data 
                        this.initialValue_budget.splice(0); // Clear existing data 

                        // Create a deep copy of the initial data and store it separately
                        this.initialValue_budget = res.data.map(item => ({
                            budget_fnd_time: item.fnd_time,
                            budget_src_fund: item.fnd_source,
                            budget_amount: item.fnd_amount
                        }));
                        res.data.forEach((item, index) => {
                            // Map each item to a new object with desired property names
                            const value = parseFloat(item.fnd_amount.replace(/,/g, ''));
                            const roundedValue = value.toFixed(2);
                            const formattedValue = parseFloat(roundedValue).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                            const newItem = {
                                budget_fnd_time: item.fnd_time,
                                budget_src_fund: item.fnd_source,
                                budget_amount: formattedValue
                            };
                            this.budget.push(newItem); // Assign each mapped item to budget using the index
                        });
                    } else {
                        this.budget.splice(0);
                        this.budget.push({ budget_fnd_time: "", budget_src_fund: "", budget_amount: "" });
                        this.initialValue_budget = [{ budget_fnd_time: "", budget_src_fund: "", budget_amount: "" }];
                    }
                })
                .catch((error) => {
                    console.error('Error fetching budget data:', error);
                });
        },
        async saveOrgStructure() {
            try {
                this.isLoading = true;
                const formData = new FormData();
                for (const key in this.formOrgStructure) {
                    formData.append(key, this.formOrgStructure[key]);
                }
                // Append budget data
                this.budget.forEach((budgetItem, index) => {
                    for (const key in budgetItem) {
                        if (budgetItem.hasOwnProperty(key)) {
                            formData.append(`budget[${index}][${key}]`, budgetItem[key]);
                        }
                    }
                });
                //append ISSP ID
                const startYear = (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY : new Date().getFullYear();
                const endYear = (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY : new Date().getFullYear();
                const agency = (this.agencyID > 0) ? this.agencyID : this.initialAgencyID;
                formData.append('ssp_id', this.ssp_id);
                formData.append('ssp_startYear', startYear);
                formData.append('ssp_endYear', endYear);
                formData.append('ssp_agency', agency);
                formData.append('agencyID', agency);
                formData.append('verifyStartYear', startYear);
                formData.append('verifyEndYear', endYear);
                const response = await axios.post('/store-org-struct', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    },
                });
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
                } else if (response.data.status === 'invalid') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Non-existing affiliated Agency!',
                        text: response.data.error,
                    });
                } else {
                    // Success case
                    Swal.fire({
                        icon: 'success',
                        title: 'Organizational Structure saved successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        this.isLoading = true;
                        this.getOrgStructureData();
                    });
                }
            } catch (error) {
                // Handle network errors or other unexpected errors
                if (error.code == 419) {
                    window.location.reload();
                }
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
        async saveStratConcerns() {
            try {
                this.isLoading = true;
                const formData = new FormData();
                //Append Org. Structure data
                for (const key in this.formOrgStructure) {
                    formData.append(key, this.formOrgStructure[key]);
                }
                // Append budget data
                this.budget.forEach((budgetItem, index) => {
                    for (const key in budgetItem) {
                        if (budgetItem.hasOwnProperty(key)) {
                            formData.append(`budget[${index}][${key}]`, budgetItem[key]);
                        }
                    }
                });
                // Append ict use data
                this.ict_use.forEach((ictItem, index) => {
                    for (const key in ictItem) {
                        if (ictItem.hasOwnProperty(key)) {
                            formData.append(`ict_use[${index}][${key}]`, ictItem[key]);
                        }
                    }
                });
                //alert(this.major_final_output);
                if (typeof this.major_final_output === 'object' && this.major_final_output !== null) {
                    // Extract the relevant property from the object (e.g., id)
                    this.major_final_output = this.major_final_output.mfo_desc;
                } else if (this.major_final_output !== null && this.major_final_output !== 'null' && this.major_final_output !== 'undefined') {
                    this.major_final_output = this.major_final_output;
                } else {
                    this.major_final_output = '';
                }
                //append ISSP ID and others
                formData.append('ssp_id', this.ssp_id ?? 0);
                formData.append('mfo_id', this.mfo_id);
                formData.append('ops_id', this.ops_id);
                formData.append('major_final_output', this.major_final_output);
                formData.append('critical_mngt', this.critical_mngt);
                const startYear = (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY : new Date().getFullYear();
                const endYear = (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY : new Date().getFullYear();
                formData.append('ssp_startYear', startYear);
                formData.append('ssp_endYear', endYear);
                formData.append('agencyID', (this.agencyID > 0) ? this.agencyID : this.initialAgencyID);
                formData.append('verifyStartYear', startYear);
                formData.append('verifyEndYear', endYear);
                const response = await axios.post('/store-stratConcern', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                        "X-CSRF-TOKEN": this.getCSRFToken(),
                    },
                });
                console.log(response.data);
                if (response.data.status === 'validation') {
                    // Update errors object with validation errors
                    this.errors_mod = response.data.errors;
                    this.isLoading = false;
                } else if (response.data.status === 'failed') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.data.error,
                    });
                } else if (response.data.status === 'invalid') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Non-existing affiliated Agency!',
                        text: response.data.error,
                    }).then(() => {
                        this.closeModal();
                    });
                } else {
                    const msg = this.editMode === false ? 'added' : 'updated';
                    // Success case
                    Swal.fire({
                        icon: 'success',
                        title: 'Strategic Concern for ICT Use ' + msg + ' successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        this.closeModal();
                        this.isLoading = true;
                        let operationPromise;
                        this.mfoTable.resetTable();
                        // Determine which operation to perform based on `ssp_id`
                        operationPromise = this.getOrgStructureData();

                        // Ensure the spinner is hidden after all processes have completed
                        operationPromise
                            .finally(() => {
                                this.isLoading = false;
                                //this.mfoTable.resetTable();
                            });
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
            } finally {
                this.isLoading = false;
            }
        },
        //load database required list
        async loadMFOs() {
            try {
                const response = await fetch("/get-mfos/" + this.ssp_id);
                const mfos = await response.json();
                // Map sysList to array of objects with label and value properties
                const uniqueMFOs = [...new Set(mfos.map(item => item.mfo_desc))];

                // Map unique item units to an array of objects with label and value properties
                this.MFOsArray = uniqueMFOs.map(mfo => ({
                    mfo_desc: mfo
                }));
                this.errors.present_ict_situation = [''];
            } catch (error) {
                console.error(error);
            } finally {
                this.isLoading = false;
            }
        },
        //load fund sources list
        async loadFundSources() {
            try {
                const response = await fetch("/get-fund-sources");
                const funds = await response.json();
                // Map sysList to array of objects with label and value properties
                this.fundSourcesArray = funds.map(fnd => ({
                    fnd_id: fnd.fnd_id,
                    fnd_name: fnd.fnd_name + (fnd.fnd_code !== '' ? " (" + fnd.fnd_code + ")" : '')
                }));
            } catch (error) {
                console.error(error);
            }
        },

        calculateTotals: function () {
            // input fields and elements for totals
            const maleFilledUpInputs = document.querySelectorAll('.male-filled-up-input');
            const femaleFilledUpInputs = document.querySelectorAll('.female-filled-up-input');
            const maleContractualInputs = document.querySelectorAll('.male-contractual-input');
            const femaleContractualInputs = document.querySelectorAll('.female-contractual-input');
            const maleNonPermanentInputs = document.querySelectorAll('.male-non-permanent-input');
            const femaleNonPermanentInputs = document.querySelectorAll('.female-non-permanent-input');

            // variables to store totals
            let totalFilledUp = 0;
            let totalContractual = 0;
            let totalNonPermanent = 0;
            let totalMale = 0;
            let totalFemale = 0;
            let totalEmployees = 0;

            // calculating total for male employees
            maleFilledUpInputs.forEach(input => {
                totalMale += parseInt(input.value) || 0;
            });
            maleContractualInputs.forEach(input => {
                totalMale += parseInt(input.value) || 0;
            });
            maleNonPermanentInputs.forEach(input => {
                totalMale += parseInt(input.value) || 0;
            });

            // calculating total for female employees
            femaleFilledUpInputs.forEach(input => {
                totalFemale += parseInt(input.value) || 0;
            });
            femaleContractualInputs.forEach(input => {
                totalFemale += parseInt(input.value) || 0;
            });
            femaleNonPermanentInputs.forEach(input => {
                totalFemale += parseInt(input.value) || 0;
            });

            // calculating total for filled up positions
            maleFilledUpInputs.forEach(input => {
                totalFilledUp += parseInt(input.value) || 0;
            });
            femaleFilledUpInputs.forEach(input => {
                totalFilledUp += parseInt(input.value) || 0;
            });

            // calculating total for contractual positions
            maleContractualInputs.forEach(input => {
                totalContractual += parseInt(input.value) || 0;
            });
            femaleContractualInputs.forEach(input => {
                totalContractual += parseInt(input.value) || 0;
            });

            // calculating totals for non-permanent positions
            maleNonPermanentInputs.forEach(input => {
                totalNonPermanent += parseInt(input.value) || 0;
            });
            femaleNonPermanentInputs.forEach(input => {
                totalNonPermanent += parseInt(input.value) || 0;
            });

            // calculating total employees
            totalEmployees = totalMale + totalFemale;

            // updating the HTML elements with calculated totals
            this.totalEmp = {
                totalFilledUpElement: totalFilledUp.toString(),
                totalContractualElement: totalContractual.toString(),
                totalNonPermanentElement: totalNonPermanent.toString(),
                totalMaleElement: totalMale.toString(),
                totalFemaleElement: totalFemale.toString(),
                totalEmployeesElement: totalEmployees.toString(),
            };
        },

        onInputChange(event, field, frm) {
            const value = frm === 'frm' ? this.formOrgStructure[field] : event.target.value;
            const errorsTarget = frm === 'frm' ? this.errors : this.errors_mod;
            //alert(value);
            if (value) {
                errorsTarget[field] = null;
            } else {
                errorsTarget[field] = ['This field is required.'];
            }
        },
        //Validations
        handleInput(event, item, err, field, type) {
            item[field] = event.target.value; // Ensure v-model binding
            if (type === 'frm') {
                if (field === 'budget_src_fund' || !item[field]) {
                    this.errors[err] = item[field] ? null : ['This field is required.'];
                } else {
                    //let value = event.target.value;
                    let cleanedValue = item[field].replace(/[^0-9.]/g, '');
                    // Validate the cleaned value to ensure it's a valid number format
                    const isValidNumber1 = cleanedValue === '' || /^[0-9]*\.?[0-9]*$/.test(cleanedValue);
                    const isValidNumber2 = !isNaN(item[field]) || !isNaN(parseFloat(item[field])) || /^(\d*\.?\d*)$/.test(item[field]);
                    if (item[field] === '') {
                        // Show error if the field is empty
                        this.errors[err] = ['This field is required.'];
                    } else if (isValidNumber1 && isValidNumber2) {
                        this.errors[err] = [];
                        if (!isValidNumber2) {
                            this.errors[err] = ['This field only accepts numeric values.'];
                        }
                    } else {
                        // Set an error if the cleaned value is not a valid number format
                        this.errors[err] = ['This field only accepts numeric values.'];
                    }
                    // Update the model value
                    item[field] = cleanedValue;
                }
            } else {
                this.errors_mod[err] = item[field] ? null : ['This field is required.'];
            }
        },
        //Add ICT USe Row
        addICT_Use() {
            for (let i = 0; i < this.ict_use.length; i++) {
                const item = this.ict_use[i];

                // Check if problem or intended field is empty
                if (item.problem === "" && item.intended === "") {
                    // Handle empty fields (example: log to console or set an error flag)
                    this.errors_mod[`ict_use.${i}.problem`] = ['This field is required.'];
                    this.errors_mod[`ict_use.${i}.intended`] = ['This field is required.'];
                    return;
                } else if (item.problem === "") {
                    this.errors_mod[`ict_use.${i}.problem`] = ['This field is required.'];
                    return;
                } else if (item.intended === "") {
                    this.errors_mod[`ict_use.${i}.intended`] = ['This field is required.'];
                    return;
                } else {
                    this.errors_mod[`ict_use.${i}.problem`] = [''];
                    this.errors_mod[`ict_use.${i}.intended`] = [''];
                }
            }
            this.ict_use.push({ con_id: 0, int_time: "", problem: "", intended: "" });
        },
        //Add ICT Budget Row
        addRowBudget() {
            for (let i = 0; i < this.budget.length; i++) {
                const item = this.budget[i];

                // Check if budget_src_fund or budget_amount field is empty
                if (item.budget_src_fund === "" && item.budget_amount === "") {
                    // Handle empty fields (example: log to console or set an error flag)
                    this.errors[`budget.${i}.budget_src_fund`] = ['This field is required.'];
                    this.errors[`budget.${i}.budget_amount`] = ['This field is required.'];
                    return;
                } else if (item.budget_src_fund === "") {
                    this.errors[`budget.${i}.budget_src_fund`] = ['This field is required.'];
                    return;
                } else if (item.budget_amount === "") {
                    this.errors[`budget.${i}.budget_amount`] = ['This field is required.'];
                    return;
                } else {
                    this.errors[`budget.${i}.budget_src_fund`] = [''];
                    this.errors[`budget.${i}.budget_amount`] = [''];
                }
            }

            // Check for duplicate budget_src_fund
            if (this.budget.length > 1) {
                const selectedFunds = this.budget.slice(0, this.budget.length - 1).map(b => b.budget_src_fund);
                const newBudgetSource = this.budget[this.budget.length - 1].budget_src_fund;

                if (selectedFunds.includes(newBudgetSource)) {
                    this.errors[`budget.${this.budget.length - 1}.budget_src_fund`] = ['This source of funds has already been selected.'];
                    return;
                }
            }

            // If there are no errors, add a new row
            this.budget.push({ budget_fnd_time: "", budget_src_fund: "", budget_amount: "" });
        },
        removeRow: function (index, fnd_time, type) {
            if (this.budget.length > 1) {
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
                            title: 'Current Annual ICT Budget deleted successfully.',
                            confirmButtonColor: '#0c6bcb',
                        }).then(() => {
                            if (fnd_time != null) {
                                this.delStratConcern(fnd_time, type);
                            }
                            this.errors[`budget.${index}.budget_src_fund`] = [''];
                            this.errors[`budget.${index}.budget_amount`] = [''];
                            this.budget.splice(index, 1);
                        });
                    }
                });
            }
        },
        removeICT_Use: function (index, id, type) {
            if (this.ict_use.length > 1) {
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
                            title: 'Problem and Intended Use of ICT deleted successfully.',
                            confirmButtonColor: '#0c6bcb',
                        }).then(() => {
                            if (id > 0) {
                                this.delStratConcern(id, type);
                            }
                            this.errors_mod[`ict_use.${index}.problem`] = [''];
                            this.errors_mod[`ict_use.${index}.intended`] = [''];
                            this.ict_use.splice(index, 1);
                        });
                    }
                });
            }
        },
        //Delete Strategic Concern for ICT Use record/ item
        delStratConcern(id, type) {
            try {
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = axios.delete('/del-strat_concern/' + id + '/' + type);
                //success deletion
                console.log('Item deleted:', id);
            } catch (error) {
                console.error('Error deleting item:', error);
            }
        },
        validateNumber: function (event, field) {
            this.calculateTotals();
            if (!this.formOrgStructure[field]) {
                this.errors[field] = ['This field is required.'];
            } else {
                this.errors[field] = isNaN(this.formOrgStructure[field]) ? ['This field only accepts numeric values.'] : [''];
            }
            this.formOrgStructure[field] = event.target.value.replace(/[^\d]/g, '');
        },

        // call method before submitting the form
        onSubmit: function () {
            this.calculateTotals();
            // submit form data
        },
        getValue(value) {
            //console.log('Editor Value:', value);
            if (value) {
                this.errors.present_ict_situation = null;
            } else {
                this.errors.present_ict_situation = ['This field is required.'];
            }
        },
        // modal
        openModal: function () {
            this.isOpen = true;
            // if (this.editMode == false) {
            //     this.ict_use = reactive([{ problem: '', intended: ''}]);
            // }
        },
        editModal: function () {
            this.isOpen = true;
        },
        closeModal: function () {
            this.editMode = false;
            this.isOpen = false;
            this.reset();
        },

        reset: function () {
            this.mfo_id = 0;
            this.ops_id = 0;
            this.major_final_output = '';
            this.critical_mngt = '';
            this.ict_use = reactive([{ con_id: 0, int_time: "", problem: '', intended: '' }]);
            this.errors_mod = {};
        },

        edit_strat_con: function (mfo_id, mfo_desc, ops_id, ops_desc) {
            this.mfo_id = mfo_id;
            this.ops_id = ops_id;
            this.major_final_output = mfo_desc;
            this.critical_mngt = ops_desc;
            this.editMode = true;

            // Ensure that the selected itm_unit value is correctly set in the <v-select> component
            // Find the index of the selected itm_unit in unitsArray
            const unitIndex = this.MFOsArray.findIndex(mfo => mfo.mfo_desc === mfo_desc);
            // If the selected itm_unit is found, set it as the selected value in frmModal
            if (unitIndex !== -1) {
                this.major_final_output = this.MFOsArray[unitIndex];
            }
            this.isLoading = true;
            this.openModal();
            this.getICTUses(ops_id);
        },
        //load problems and intended ict use
        getICTUses(ops_id) {
            axios
                .get("/get-ict-uses/" + ops_id)
                .then((res) => {
                    if (res.data.length > 0) {
                        this.ict_use.splice(0); // Clear existing data
                        res.data.forEach((item, index) => {
                            // Map each item to a new object with desired property names
                            const newItem = {
                                con_id: item.con_id,
                                problem: item.con_desc,
                                intended: item.use_desc,
                                int_time: item.use_time,
                            };
                            this.ict_use.push(newItem); // Assign each mapped item to budget using the index
                        });
                    } else {
                        this.ict_use.splice(0);
                        this.ict_use.push({ con_id: 0, int_time: "", problem: "", intended: "" });
                    }
                    this.isLoading = false;
                })
                .catch((error) => {
                    console.error('Error fetching budget data:', error);
                });
        },
        //Delete entire Strat concerns for ICT USe
        delRecord(type) {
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
                    if (this.mfo_id) {
                        this.delStratConcern(this.mfo_id, type);
                    }
                    //Success case
                    Swal.fire({
                        icon: 'success',
                        title: 'Strategic Concern for ICT Use deleted successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        this.closeModal();
                        this.isLoading = true;
                        this.mfoTable.resetTable();
                        this.loadMFOs();
                    });
                }
            });
        },
        checkYears() {
            this.getOrgStructureData();
            this.errors.present_ict_situation = [''];
        },
        //function to be call if agency changes
        checkAgency() {
            this.getOrgStructureData();
            this.errors.present_ict_situation = [''];
            this.errors = {};
            this.errors_mod = {};
        },
        getSelCY() {
            const globalState = inject('globalState');
            this.startCY = globalState.globalStartCY;
            this.endCY = globalState.globalEndCY;
        },
        getSelAgency() {
            const globalStateAgency = inject('globalStateAgency');
            this.initialAgencyID = globalStateAgency.globalAgencyID;
        },
    },
    get methods() {
        return this._methods;
    },
    set methods(value) {
        this._methods = value;
    },
    // created(){
    //     this.selVersion = localStorage.getItem("versionNo");
    // },
    mounted() {
        //Get selected calendar year
        this.getSelCY();
        this.getSelAgency();
        this.getOrgStructureData();
        this.loadFundSources();
        this.statusStage = this.isspStatus;
    },
    watch: {
        startYear: 'checkYears',
        endYear: 'checkYears',
        agencyID: 'checkAgency',
        // apply past revisions data
        revisions(newRevisions) {
            // console.log("🚀 ~ revisions ~ newRevisions:", newRevisions)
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