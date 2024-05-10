<template>
    <!-- flash message -->
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <form @submit.prevent="submit">
            <!-- A. Regional Office Details -->
            <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-8" v-if="$page.props.agency_profile1 !== undefined">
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
                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                            required v-model="frmAgency.agn_head_fname" @input="clearError('agn_head_fname')" placeholder="First Name *"
                            />
                        </div>
                        <p v-if="errors.agn_head_fname" class="text-red-500 text-sm text-error">{{ errors.agn_head_fname[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_head_mi" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                            v-model="frmAgency.agn_head_mi" placeholder="Middle Initial"/>
                        </div>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_head_lname" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                            required v-model="frmAgency.agn_head_lname" @input="clearError('agn_head_lname')" placeholder="Surname *"/>
                        </div>
                        <p v-if="errors.agn_head_lname" class="text-red-500 text-sm text-error">{{ errors.agn_head_lname[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_head_sfx" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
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
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md" required
                                v-model="frmAgency.agn_cntct_fname" @input="clearError('agn_cntct_fname')" placeholder="First Name *"/>
                        </div>
                        <p v-if="errors.agn_cntct_fname" class="text-red-500 text-sm text-error">{{ errors.agn_cntct_fname[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_cntct_mi" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                            v-model="frmAgency.agn_cntct_mi" placeholder="Middle Initial"/>
                        </div>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_cntct_lname" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                            required v-model="frmAgency.agn_cntct_lname" @input="clearError('agn_cntct_lname')" placeholder="Surname *"/>
                        </div>
                        <p v-if="errors.agn_cntct_lname" class="text-red-500 text-sm text-error">{{ errors.agn_cntct_lname[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_cntct_sfx" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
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
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md" required
                                v-model="frmAgency.agn_cntct_email" @input="validateEmail('agn_cntct_email')" placeholder="Contact Person Email Address *"/>
                        </div>
                        <p v-if="errors.agn_cntct_email" class="text-red-500 text-sm text-error">{{ errors.agn_cntct_email[0] }}</p>
                    </div>
                    <div class="w-12"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">Contact Number/s
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <input id="agn_cntct_no" v-model="frmAgency.agn_cntct_no" @input="validateNumber($event, 'agn_cntct_no')" placeholder="Contact Person Phone Number/s *"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] my-1 block w-72 h-10 border-gray-400 w-full rounded-md" required/>
                        </div>
                        <p v-if="errors.agn_cntct_no" class="text-red-500 text-sm text-error">{{ errors.agn_cntct_no[0] }}</p>
                    </div>
                    <div class="w-12"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">Agency Official Website Link
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="agn_web_link" type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md" required
                                v-model="frmAgency.agn_web_link" @input="clearError('agn_web_link')"/>
                        </div>
                        <p v-if="errors.agn_web_link" class="text-red-500 text-sm text-error">{{ errors.agn_web_link[0] }}</p>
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
                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                            required v-model="frmAgency.isp_des_fname" @input="clearError('isp_des_fname')" placeholder="First Name *"/>
                        </div>
                        <p v-if="errors.isp_des_fname" class="text-red-500 text-sm text-error">{{ errors.isp_des_fname[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="isp_des_mi" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                            v-model="frmAgency.isp_des_mi" placeholder="Middle Initial"/>
                        </div>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="isp_des_lname" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
                            required v-model="frmAgency.isp_des_lname" @input="clearError('isp_des_lname')" placeholder="Surname *"/>
                        </div>
                        <p v-if="errors.isp_des_lname" class="text-red-500 text-sm text-error">{{ errors.isp_des_lname[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row text-white label-text">-</span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="isp_des_sfx" type="text"
                            class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md"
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
                        <v-select @update:modelValue="checkSelectedValue" class="border-gray-400 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] rounded-md" id="isp_des_position" v-model="frmAgency.isp_des_position" :options="positionApiArray" label="position" placeholder="Select Position" required></v-select>
                        <p v-if="errors.isp_des_position" class="text-red-500 text-sm text-error">{{ errors.isp_des_position[0] }}</p>
                </div>
                <div class="flex justify-between mt-10 mx-5">
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">Email Address/es
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="isp_des_email" type="text"
                                class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md" required
                                v-model="frmAgency.isp_des_email" @input="validateEmail('isp_des_email')"/>
                        </div>
                        <p v-if="errors.isp_des_email" class="text-red-500 text-sm text-error">{{ errors.isp_des_email[0] }}</p>
                    </div>
                    <div class="w-12"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">Contact Number/s
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <input id="isp_des_cntct_no" v-model="frmAgency.isp_des_cntct_no" @input="validateNumber($event, 'isp_des_cntct_no')" 
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] my-1 block w-72 h-10 border-gray-400 w-full rounded-md" required/>
                        </div>
                        <p v-if="errors.isp_des_cntct_no" class="text-red-500 text-sm text-error">{{ errors.isp_des_cntct_no[0] }}</p>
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
                <div class="mt-4 mx-5">
                    <FileUpload ref="img_file" class="bg-transparent overflow-hidden"  :initial-value="file_org_chart" @file-selected="handleFileSelected"  @error-message="error_msg" @clear-error="clearErrorChart"/>
                    <p v-if="errors.file_org_chart" class="text-red-500 text-sm mt-1 text-error">{{ errors.file_org_chart[0] }}</p>
                </div>
                <div class="flex justify-between mt-10 mx-5">
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">No. of Regional/Extension Offices
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="oc_no_reg_offices" type="number"
                                class="my-1 block w-72 h-10 border-gray-400 w-full no-stepper rounded-md" required
                                v-model="frmAgency.oc_no_reg_offices" placeholder="0" @input="clearError('oc_no_reg_offices')"/>
                        </div>
                        <p v-if="errors.oc_no_reg_offices" class="text-red-500 text-sm text-error">{{ errors.oc_no_reg_offices[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">No. of Provincial Offices
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="oc_no_prov_offices" type="number"
                                class="my-1 block w-72 h-10 border-gray-400 w-full no-stepper rounded-md" required
                                v-model="frmAgency.oc_no_prov_offices" placeholder="0" @input="clearError('oc_no_prov_offices')"/>
                        </div>
                        <p v-if="errors.oc_no_prov_offices" class="text-red-500 text-sm text-error">{{ errors.oc_no_prov_offices[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">No. of Other Offices
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="oc_no_other_offices" type="number"
                                class="my-1 block w-72 h-10 border-gray-400 w-full no-stepper rounded-md" required
                                v-model="frmAgency.oc_no_other_offices" placeholder="e.g. District, Field, etc." @input="clearError('oc_no_other_offices')"/>
                        </div>
                        <p v-if="errors.oc_no_other_offices" class="text-red-500 text-sm text-error">{{ errors.oc_no_other_offices[0] }}</p>
                    </div>
                    <div class="w-16"></div>
                    <div class="w-full md:w-3\/6">
                        <span class="flex flex-row label-text">No. of Actual Plantilla Positions
                            &nbsp;<span class="text-red-500">*</span></span>
                        <div class="mt-0 flex justify-between">
                            <TextInput id="oc_no_actual_plntlla_pos" type="number"
                                class="my-1 block w-72 h-10 border-gray-400 w-full no-stepper rounded-md" required
                                v-model="frmAgency.oc_no_actual_plntlla_pos" placeholder="0" @input="clearError('oc_no_actual_plntlla_pos')"/>
                        </div>
                        <p v-if="errors.oc_no_actual_plntlla_pos" class="text-red-500 text-sm text-error">{{ errors.oc_no_actual_plntlla_pos[0] }}</p>
                        <div class="mb-8"></div>
                    </div>
                </div>
            </div>
            <div class="flex flex-row justify-end mt-12">
                <div class="flex flex-row gap-3">
                    <button type="button"
                        class="inline-flex items-center px-10 py-3 bg-container border border-black rounded-lg font-semibold text-sm text-black capitalize tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-150" 
                        @click=" cancel(); ">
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
import FileUpload from "../FileUpload.vue";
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
        'v-select': VueSelect,
        FileUpload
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
            file_oc: null,
            file_org_chart: this.$page.props.agency_profile2 !== null && this.$page.props.agency_profile2.agn_org_chart !== null ? this.$page.props.agency_profile2.agn_org_chart : '',
            errors: {},
            positionApiArray: [],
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
        handleFileSelected(file) {
            this.file_oc = file; // Store the selected file in the parent component
        },
        checkSelectedValue(value) {
            if (value === '' || value === null) {
                this.errors.isp_des_position = ['This field is required.'];
            } else {
                this.errors.isp_des_position = [''];
            }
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
                //formData.append('file_func_chart', file2);
                formData.append('file_org_chart', this.file_oc === undefined || this.file_oc === 'null' || this.file_oc === '' ? '' : this.file_oc);
                const response = await axios.post('/store-agency-profile', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });
                console.log(response.data);
                if (response.data.status === 'validation') {
                    // Update errors object with validation errors
                    this.error_msg();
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
        error_msg() {
            this.errors.file_org_chart = ['This field is required.'];
        },
        clearErrorChart(){
            if (this.file_oc instanceof File && this.file_oc.type.startsWith('image/')) {
                // Valid image file
                this.errors.file_org_chart = [''];
            } else {
                // Not a valid image file
                this.error_msg();
            }
        },
        cancel: function () {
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
            if (this.file_org_chart) {
                this.file_org_chart = '';
                this.file_oc = '';
            }
            this.callDeleteImage();
        },
        callDeleteImage() {
            // Call deleteImage() from the imported component FileUpload.vue
            this.$refs.img_file.deleteImage();
        }
    },
    mounted() {
        this.loadPositions();
        // If there's an initial value, set it to the file property
        if (this.file_org_chart) {
            this.file_oc = this.file_org_chart;
        }
    }
};
</script>
