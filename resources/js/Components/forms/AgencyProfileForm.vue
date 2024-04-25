<template>
    <!-- flash message -->
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <form @submit.prevent="submit">
            <!-- <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8"
                role="alert" v-bind="$page" v-if="$page.props.flash.message">
                <div class="flex">
                    <div>
                        <p class="text-sm">
                            {{ $page.props.flash.message }}
                        </p>
                    </div>
                </div>
            </div> -->

            <!-- A. Regional Office Details -->
            <div class="mt-8 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" v-if="$page.props.agency_profile1 !== undefined">
                <p class="font-bold text-black card-title mt-5 ml-5">
                    <!-- *Name of Agency* -->
                    {{ $page.props.agency_profile1.agn_name }}
                    <hr class="title-hr" />
                </p>
                <div class="flex justify-between mt-10 mx-5">
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">Name of Agency Head
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_head_fname" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full"
                            required v-model="frmAgency.agn_head_fname" @input="clearError('agn_head_fname')" placeholder="First Name *"
                            />
                        </div>
                        <p v-if="errors.agn_head_fname" class="text-red-500 text-xs text-error">{{ errors.agn_head_fname[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_head_mi" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full"
                            v-model="frmAgency.agn_head_mi" placeholder="Middle Initial"/>
                        </div>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_head_lname" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full"
                            required v-model="frmAgency.agn_head_lname" @input="clearError('agn_head_lname')" placeholder="Surname *"/>
                        </div>
                        <p v-if="errors.agn_head_lname" class="text-red-500 text-xs text-error">{{ errors.agn_head_lname[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_head_sfx" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full"
                            v-model="frmAgency.agn_head_sfx" placeholder="Suffix"/>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-10 mx-5">
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">Name of Contact Person
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_cntct_fname" type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full" required
                                v-model="frmAgency.agn_cntct_fname" @input="clearError('agn_cntct_fname')" placeholder="First Name *"/>
                        </div>
                        <p v-if="errors.agn_cntct_fname" class="text-red-500 text-xs text-error">{{ errors.agn_cntct_fname[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_cntct_mi" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full"
                            v-model="frmAgency.agn_cntct_mi" placeholder="Middle Initial"/>
                        </div>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_cntct_lname" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full"
                            required v-model="frmAgency.agn_cntct_lname" @input="clearError('agn_cntct_lname')" placeholder="Surname *"/>
                        </div>
                        <p v-if="errors.agn_cntct_lname" class="text-red-500 text-xs text-error">{{ errors.agn_cntct_lname[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_cntct_sfx" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full"
                            v-model="frmAgency.agn_cntct_sfx" placeholder="Suffix"/>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between mt-10 mx-5">
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">Email Address
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_cntct_email" type="email"
                                class="my-1 block w-72 h-10 border-gray-400 w-full" required
                                v-model="frmAgency.agn_cntct_email" @input="validateEmail('agn_cntct_email')" placeholder="Contact Person Email Address *"/>
                        </div>
                        <p v-if="errors.agn_cntct_email" class="text-red-500 text-xs text-error">{{ errors.agn_cntct_email[0] }}</p>
                    </div>
                    <div class="w-12"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">Contact Number/s
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <input id="agn_cntct_no" v-model="frmAgency.agn_cntct_no" @input="validateNumber($event, 'agn_cntct_no')" placeholder="Contact Person Phone Number/s *"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] my-1 block w-72 h-10 border-gray-400 w-full" required/>
                        </div>
                        <p v-if="errors.agn_cntct_no" class="text-red-500 text-xs text-error">{{ errors.agn_cntct_no[0] }}</p>
                    </div>
                    <div class="w-12"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">Agency Official Website Link
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_web_link" type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full" required
                                v-model="frmAgency.agn_web_link" @input="clearError('agn_web_link')"/>
                        </div>
                        <p v-if="errors.agn_web_link" class="text-red-500 text-xs text-error">{{ errors.agn_web_link[0] }}</p>
                        <div class="mb-8"></div>
                    </div>
                </div>
            </div>
             <!-- B. IS Planner -->
             <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <p class="font-bold text-black card-title mt-5 ml-5">
                    IS Planner
                    <hr class="title-hr" />
                </p>
                <p class="note-lbl mt-5 ml-5">
                    Indicate the complete name of the designated IS Planner, their respective plantilla position, e-mail address/es, and contact number/s.
                </p>
                <div class="flex justify-between mt-10 mx-5">
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">Name of Designated IS Planner
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="isp_des_fname" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full"
                            required v-model="frmAgency.isp_des_fname" @input="clearError('isp_des_fname')" placeholder="First Name *"/>
                        </div>
                        <p v-if="errors.isp_des_fname" class="text-red-500 text-xs text-error">{{ errors.isp_des_fname[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="isp_des_mi" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full"
                            v-model="frmAgency.isp_des_mi" placeholder="Middle Initial"/>
                        </div>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="isp_des_lname" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full"
                            required v-model="frmAgency.isp_des_lname" @input="clearError('isp_des_lname')" placeholder="Surname *"/>
                        </div>
                        <p v-if="errors.isp_des_lname" class="text-red-500 text-xs text-error">{{ errors.isp_des_lname[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="isp_des_sfx" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full"
                            v-model="frmAgency.isp_des_sfx" placeholder="Suffix"/>
                        </div>
                    </div>
                </div>
                <div class="mt-8 mx-5">
                    <span class="flex flex-row label-text">Plantilla Position
                        &nbsp;<span class="text-red-500">*</span></span>
                        <!-- <select name="isp_des_position" id="isp_des_position"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] my-1 block w-72 h-10 border-gray-400 w-full"
                            v-model="frmAgency.isp_des_position" required @input="filterOptions"> -->
                            <!-- fetch positions from api -->
                            <!-- <option value="" disabled selected>Select Position</option>
                            <option v-for="position in positionApiArray" :value="position">{{ position }}</option>
                        </select> -->
                        <v-select  @update:modelValue="checkSelectedValue" class="border-gray-400 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" id="isp_des_position" v-model="frmAgency.isp_des_position" :options="positionApiArray" label="position" placeholder="Select Position" required></v-select>
                        <p v-if="errors.isp_des_position" class="text-red-500 text-xs text-error">{{ errors.isp_des_position[0] }}</p>
                </div>
                <div class="flex justify-between mt-10 mx-5">
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">Email Address/es
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="isp_des_email" type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full" required
                                v-model="frmAgency.isp_des_email" @input="validateEmail('isp_des_email')"/>
                        </div>
                        <p v-if="errors.isp_des_email" class="text-red-500 text-xs text-error">{{ errors.isp_des_email[0] }}</p>
                    </div>
                    <div class="w-12"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">Contact Number/s
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <input id="isp_des_cntct_no" v-model="frmAgency.isp_des_cntct_no" @input="validateNumber($event, 'isp_des_cntct_no')" 
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] my-1 block w-72 h-10 border-gray-400 w-full" required/>
                        </div>
                        <p v-if="errors.isp_des_cntct_no" class="text-red-500 text-xs text-error">{{ errors.isp_des_cntct_no[0] }}</p>
                        <div class="mb-8"></div>
                    </div>
                </div>
            </div>

            <!-- C. Organizational Chart -->
            <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <p class="font-bold text-black card-title mt-5 ml-5">
                   Organizational Chart
                    <hr class="title-hr" />
                </p>
                <p class="note-lbl mt-5 ml-5">
                    Indicate the total number of employees including those on part-time or full-time basis, regular, contractual, and casual employees and those assigned to regional/extension, provincial, and other offices. Indicate the number of regional offices,
                    provincial offices, and other offices, if any.
                </p>
                <div class="mt-8 mx-5">
                    <div class="image-upload rounded-lg">
                        <div
                            class="drop-zone rounded-lg"
                            @drop="dropHandler_oc"
                            @dragover.prevent
                            :class="{ 'drag-over': isDragOver_oc }"
                        >
                            <center><div v-if="image_oc" class="image-preview"> 
                                <span class="delete-icon" @click="deleteImage('img_oc');">&#10006;</span>
                                <img :src="image_oc" alt="Uploaded Image" />
                                <hr class="mt-5 img-hr">
                            </div></center>
                            <font-awesome-icon
                                icon="fa-solid fa-cloud-arrow-up"
                                class="icon-large mt-4" color="#0C6787"
                            /><br>
                            <p class="mt-4">Drag and drop your file here<br> or</p><br>
                            <!-- <input type="file" @change="fileSelected" /> -->
                            <button type="button" @click="openFileInputOC">Browse</button>
                            <input
                                ref="fileInput_oc"
                                type="file"
                                name="file_org_chart"
                                id="file_org_chart"
                                style="display: none;"
                                @change="fileSelected_oc"
                                accept="image/*"
                                required
                            />
                            <p class="mt-4 text-gray-400">Maximum file size: 10 MB</p>
                        </div>
                    </div>
                    <p v-if="errors.file_org_chart" class="text-red-500 text-xs text-error">{{ errors.file_org_chart[0] }}</p>
                </div>
                <div class="flex justify-between mt-10 mx-5">
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">No. of Regional/Extension Offices
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="oc_no_reg_offices" type="number"
                                class="my-1 block w-72 h-10 border-gray-400 w-full no-stepper" required
                                v-model="frmAgency.oc_no_reg_offices" placeholder="0" @input="clearError('oc_no_reg_offices')"/>
                        </div>
                        <p v-if="errors.oc_no_reg_offices" class="text-red-500 text-xs text-error">{{ errors.oc_no_reg_offices[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">No. of Provincial Offices
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="oc_no_prov_offices" type="number"
                                class="my-1 block w-72 h-10 border-gray-400 w-full no-stepper" required
                                v-model="frmAgency.oc_no_prov_offices" placeholder="0" @input="clearError('oc_no_prov_offices')"/>
                        </div>
                        <p v-if="errors.oc_no_prov_offices" class="text-red-500 text-xs text-error">{{ errors.oc_no_prov_offices[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">No. of Other Offices
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="oc_no_other_offices" type="number"
                                class="my-1 block w-72 h-10 border-gray-400 w-full no-stepper" required
                                v-model="frmAgency.oc_no_other_offices" placeholder="e.g. District, Field, etc." @input="clearError('oc_no_other_offices')"/>
                        </div>
                        <p v-if="errors.oc_no_other_offices" class="text-red-500 text-xs text-error">{{ errors.oc_no_other_offices[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">No. of Actual Plantilla Positions
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="oc_no_actual_plntlla_pos" type="number"
                                class="my-1 block w-72 h-10 border-gray-400 w-full no-stepper" required
                                v-model="frmAgency.oc_no_actual_plntlla_pos" placeholder="0" @input="clearError('oc_no_actual_plntlla_pos')"/>
                        </div>
                        <p v-if="errors.oc_no_actual_plntlla_pos" class="text-red-500 text-xs text-error">{{ errors.oc_no_actual_plntlla_pos[0] }}</p>
                        <div class="mb-8"></div>
                    </div>
                </div>
            </div>
             <!-- D. Functional Interface Chart -->
            <div class="mt-12 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                <p class="font-bold text-black card-title mt-5 ml-5">
                   Agency and its Environment (Functional Interface Chart)
                    <hr class="title-hr" />
                </p>
                <p class="note-lbl mt-5 ml-5">
                    Illustrate the agency and its clientele, stakeholders, beneficiaries, and other organizations/institutions whether in government , private or non-government institutions that greatly help/contribute in the attainment of the agency’s MFOs.
                </p>
                <div class="mt-8 mx-5">
                    <div class="image-upload rounded-lg">
                        <div
                            class="drop-zone rounded-lg"
                            @drop="dropHandler_fic"
                            @dragover.prevent
                            :class="{ 'drag-over': isDragOver_fic }"
                        >
                            <center><div v-if="image_fic" class="image-preview"> 
                                <span class="delete-icon" @click="deleteImage('img_fic');" color="red">&#10006;</span>
                                <img :src="image_fic" alt="Uploaded Image" />
                                <hr class="mt-5 img-hr">
                            </div></center>
                            <font-awesome-icon
                                icon="fa-solid fa-cloud-arrow-up"
                                class="icon-large mt-4" color="#0C6787"
                            /><br>
                            <p class="mt-4">Drag and drop your file here<br> or</p><br>
                            <button type="button" @click="openFileInputFic">Browse</button>
                            <input
                                ref="fileInput_fic"
                                type="file"
                                id="file_func_chart"
                                name="file_func_chart"
                                style="display: none;"
                                @change="fileSelected_fic"
                                accept="image/*"
                                required
                            />
                            <p class="mt-4 text-gray-400">Maximum file size: 10 MB</p>
                        </div>
                    </div>
                    <p v-if="errors.file_func_chart" class="text-red-500 text-xs text-error">{{ errors.file_func_chart[0] }}</p>
                    <div class="mb-8"></div>
                </div>
            </div>
            <div class="flex flex-row justify-end mt-12">
                <div class="flex flex-row gap-3">
                    <button type="button"
                        class="inline-flex items-center px-10 py-3 bg-container border border-black rounded-lg font-semibold text-sm text-black capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150" 
                        @click=" reset(); ">
                        Cancel
                    </button>
                    <button type="button"
                        class="inline-flex items-center px-10 py-3 bg-white border border-black rounded-lg font-semibold text-sm text-black capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150"
                        @click="saveAgencyProfile">
                        Save
                    </button>
                </div>
            </div>
        </form>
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
import TextInput from "../TextInput.vue";
import axios from "axios";
import Swal from "sweetalert2";
import VueSelect from "vue-select";
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        'v-select': VueSelect
    },
    props: ["data", "errors", "title"],
    data() {
        return {
            frmAgency: {
                agn_head_fname : this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_head_fname !== null ? this.$page.props.agency_profile1.agn_head_fname : '',
                agn_head_mi : this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_head_mi !== null ? this.$page.props.agency_profile1.agn_head_mi: '',
                agn_head_lname : this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_head_lname !== null ? this.$page.props.agency_profile1.agn_head_lname : '',
                agn_head_sfx : this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_head_sfx !== null ? this.$page.props.agency_profile1.agn_head_sfx : '',
                agn_cntct_fname: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_cntct_fname !== null ? this.$page.props.agency_profile1.agn_cntct_fname : '',
                agn_cntct_mi: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_cntct_mi !== null ? this.$page.props.agency_profile1.agn_cntct_mi : '',
                agn_cntct_lname: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_cntct_lname !== null ? this.$page.props.agency_profile1.agn_cntct_lname : '',
                agn_cntct_sfx: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_cntct_sfx !== null ? this.$page.props.agency_profile1.agn_cntct_sfx : '',
                agn_cntct_no: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_cntct_num !== null ? this.$page.props.agency_profile1.agn_cntct_num : '',
                agn_cntct_email: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_cntct_email !== null ? this.$page.props.agency_profile1.agn_cntct_email : '',
                agn_web_link: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_website !== null ? this.$page.props.agency_profile1.agn_website : '',
                isp_des_fname: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_isp_fname !== null ? this.$page.props.agency_profile1.agn_isp_fname : '',
                isp_des_mi: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_isp_mi !== null ? this.$page.props.agency_profile1.agn_isp_mi : '',
                isp_des_lname: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_isp_lname !== null ? this.$page.props.agency_profile1.agn_isp_lname : '',
                isp_des_sfx: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_isp_sfx !== null ? this.$page.props.agency_profile1.agn_isp_sfx : '',
                isp_des_position: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_isp_position !== null ? this.$page.props.agency_profile1.agn_isp_position : '',
                isp_des_email: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_isp_email !== null ? this.$page.props.agency_profile1.agn_isp_email : '',
                isp_des_cntct_no: this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_isp_contact !== null ? this.$page.props.agency_profile1.agn_isp_contact : '',
                oc_no_reg_offices : this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_regional !== null ? this.$page.props.agency_profile1.agn_regional : '',
                oc_no_prov_offices : this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_provincial !== null ? this.$page.props.agency_profile1.agn_provincial : '',
                oc_no_other_offices : this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_other_offices !== null ? this.$page.props.agency_profile1.agn_other_offices : '',
                oc_no_actual_plntlla_pos : this.$page.props.agency_profile1 !== null && this.$page.props.agency_profile1.agn_plantilla !== null ? this.$page.props.agency_profile1.agn_plantilla : '',
            },
            file_org_chart: this.$page.props.agency_profile2 !== null && this.$page.props.agency_profile2.agn_org_chart !== null ? this.$page.props.agency_profile2.agn_org_chart : '',
            file_func_chart: this.$page.props.agency_profile2 !== null && this.$page.props.agency_profile2.agn_func_chart !== null ? this.$page.props.agency_profile2.agn_func_chart : '',
            image_oc: this.$page.props.agency_profile2 !== null && this.$page.props.agency_profile2.agn_org_chart !== null && this.$page.props.agency_profile2.agn_org_chart !== ''
                            ? '/storage/file_uploads/' + this.$page.props.agency_profile2.agn_org_chart : null,
            image_fic: this.$page.props.agency_profile2 !== null && this.$page.props.agency_profile2.agn_func_chart !== null && this.$page.props.agency_profile2.agn_func_chart !== ''
                            ? '/storage/file_uploads/' + this.$page.props.agency_profile2.agn_func_chart : null,
            isDragOver_oc: false,
            isDragOver_fic: false,
            errors: {},
            positionApiArray: [],
            //checkSelectedValue()
        };
    },
    // setup() { or data() & methods()
    //     const services = reactive([
    //         {
    //             status: "",
    //             calendar: "",

    //         },
    //     ]);

    //     const addRow = () => {
    //         services.push({ status: "", calendar: "" });
    //     };
    //     const removeRow = (index) => {
    //         if (services.length > 1) {
    //             services.splice(index, 1);
    //         }
    //     };
    //     return {
    //         services,
    //         addRow,
    //         removeRow,
    //     };
    // },
    methods: {
        checkSelectedValue(value) {
            if (value === '' || value === null) {
                this.errors.isp_des_position = ['This field is required.'];
            } else {
                this.errors.isp_des_position = [''];
            }
        },
        //Org Chart Methods
        dropHandler_oc(event) {
            event.preventDefault();
            this.isDragOver_oc = false;
             // Handle dropped files
            this.handleFiles_oc(event.dataTransfer.files);
             // Handle dropped files
            const droppedFiles_oc = event.dataTransfer.files;
            // If files are dropped, trigger file input change event with the dropped file
            if (droppedFiles_oc.length > 0) {
                this.$refs.fileInput_oc.files = droppedFiles_oc;
                this.errors.file_org_chart = [''];
            }
        },
        openFileInputOC() {
            this.$refs.fileInput_oc.click();
        },
        fileSelected_oc(event) {
            this.handleFiles_oc(event.target.files);
            this.errors.file_org_chart = [''];
        },
        handleFiles_oc(files) {
            if (!files.length) return;
            const reader = new FileReader();
            reader.onload = e => {
                this.image_oc = e.target.result;
            };
            reader.readAsDataURL(files[0]);
        },
        //Functional Interface Chart Methods
        dropHandler_fic(event) {
            event.preventDefault();
            this.isDragOver_fic = false;
            this.handleFiles_fic(event.dataTransfer.files);
            const droppedFiles_fic = event.dataTransfer.files;
            // If files are dropped, trigger file input change event with the dropped file
            if (droppedFiles_fic.length > 0) {
                this.$refs.fileInput_fic.files = droppedFiles_fic;
                // Call the fileSelected_oc method to handle the dropped file
                this.errors.file_func_chart = [''];
            }
        },
        openFileInputFic() {
            this.$refs.fileInput_fic.click();
        },
        fileSelected_fic(event) {
            this.handleFiles_fic(event.target.files);
            this.errors.file_func_chart = [''];
        },
        handleFiles_fic(files) {
            if (!files.length) return;
            const reader = new FileReader();
            reader.onload = e => {
                this.image_fic = e.target.result;
            };
            reader.readAsDataURL(files[0]);
        },
        //Delete Image file/s
        deleteImage(type) {
            if (type == 'img_oc'){
                this.image_oc = null;
                this.file_org_chart = "";
                this.$refs.fileInput_oc.value = null;
                this.errors.file_org_chart = ['This field is required.'];
            }else{
                this.image_fic = null;
                this.file_func_chart = "";
                this.$refs.fileInput_fic.value = null;
                this.errors.file_func_chart = ['This field is required.'];
            }
        },
        previewImage: function (e) {
            console.log(e.target.value);
            this.form.orgChart = e.target.files[0];
        },
        //Validations
        validateNumber: function(event, field) {
            // Check if the input contains letters
            if (!this.frmAgency[field]) {
                this.errors[field] = ['This field is required.'];
            } else {
                if (isNaN(this.frmAgency[field])) {
                    // Handle the case where a non-numeric character is entered
                    this.errors[field] = ['This field only accepts numeric values.'];
                } else {
                    this.errors[field] = [''];
                }
            }
   	        this.frmAgency[field] = event.target.value.replace(/[^0-9.]/g, '');
        },
        validateEmail(field) {
            if (!this.frmAgency[field]) {
                this.errors[field] = ['This field is required.'];
            } else {
                // Clear previous error message
                this.errors[field] = null;
                // Validate email format
                if (!this.isValidEmail(this.frmAgency[field])) {
                    this.errors[field] = ['Please input a valid email address.'];
                }
            }
        },
        isValidEmail(email) {
            const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Regular expression for basic email validation
            return regex.test(email);
        },
        //Save Agency Profile Information  
        async saveAgencyProfile() {
            try {
                //append the 2 image files
                // Create a FormData object
                const formData = new FormData();
                
                // Append additional fields from frmAgency object
                for (const key in this.frmAgency) {
                    if(key === 'isp_des_position') {
                        if(this.frmAgency[key] === null){
                            formData.append(key, '');
                        }else{
                            formData.append(key, this.frmAgency[key]);
                        }
                    }else{
                        formData.append(key, this.frmAgency[key]);
                    }    
                }
                const fileInput1 = document.getElementById('file_org_chart');
                const file1 = fileInput1.files[0];

                // Append the file to the FormData object
                //formData.append('file_org_chart', file1);
                const fileInput2 = document.getElementById('file_func_chart');
                const file2 = fileInput2.files[0];
                //formData.append('file_func_chart', file2);
                formData.append('file_org_chart', file1 === undefined ? '' : file1);
                formData.append('file_func_chart', file2 === undefined ? '' : file2);
                const response = await axios.post('/store-agency-profile', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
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
        async checkSelVal(selectedVal) {
            if (selectedVal == '') {
                this.errors.isp_des_position = ['This field is required.'];
            } else {
                this.errors.isp_des_position = [''];
            }
        },
        async loadPositions() {
            try {
                const response = await fetch("/get-positions");
                const positions = await response.json();

                //this.positionApiArray = positions.map(position => position.positionDesc).sort((a, b) => a.toLowerCase().localeCompare(b.toLowerCase()));
                // Create a Set to store unique position descriptions
                const uniquePositions = new Set(positions.map(position => position.positionDesc));

                // Convert the Set back to an array and sort it
                this.positionApiArray = Array.from(uniquePositions).sort((a, b) => a.toLowerCase().localeCompare(b.toLowerCase()));
            } catch (error) {
                console.error(error);
            }
        },
        clearError(field) {
            // Check if the field is not empty
            if (this.frmAgency[field]) {
                // Clear error for a specific field
                this.errors[field] = null;
            } else {
                // If the field is empty, show the error message again
                this.errors[field] = ['This field is required.'];
            }
        },
        reset: function () {
            this.frmAgency = {
                agn_head_fname : "",
                agn_head_mi : "",
                agn_head_lname : "",
                agn_head_sfx : "",
                agn_cntct_fname: "",
                agn_cntct_mi: "",
                agn_cntct_lname: "",
                agn_cntct_sfx: "",
                agn_cntct_no: "",
                agn_cntct_email: "",
                agn_web_link: "",
                isp_des_fname: "",
                isp_des_mi: "",
                isp_des_lname: "",
                isp_des_sfx: "",
                isp_des_position: "",
                isp_des_email: "",
                isp_des_cntct_no: "",
                oc_no_reg_offices : "",
                oc_no_prov_offices : "",
                oc_no_other_offices : "",
                oc_no_actual_plntlla_pos : "",
            };
            this.deleteImage('img_oc');
            this.deleteImage('img_fic');
        },
    },
    mounted() {
        this.loadPositions(); 
    }
};
</script>
