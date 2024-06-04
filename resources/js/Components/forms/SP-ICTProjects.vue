<template>
    <div class="mx-5 pt-2 p-5 text-gray-700 bg-white rounded-b-2xl rounded-r-2xl bg-sidebar">
        <form>
            <!-- ICT Projects -->
            <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-8 mb-10">
                <div class="flex items-center justify-between">
                    <!-- ICT Project options -->
                    <select name="ict_project" id="ict_project" @change="changeICTProject"
                            class="uppercase mt-4 ml-4 my-1 block w-80 border-gray-400 bg-sidebar text-white rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" v-model="ict_project" ref="ictProjectSelect">
                            <option value="0">
                                Internal ICT Projects
                            </option>
                            <option value="1">
                                Grants-In-Aid (GIA) Projects
                            </option>
                            <option value="2">
                               Cross-Agency ICT Projects
                            </option>
                    </select>
                    <!-- Button -->
                    <div class="flex items-center">
                        <!-- Input Box -->
                        <input @input="filterTable" v-show="searchExpanded" type="text" v-model="searchQuery" placeholder="Search..." class="mt-4 mr-1 border border-gray-400 rounded px-3 py-1 transition-width duration-300 search-input" />
                        <font-awesome-icon icon="fa-solid fa-magnifying-glass" color="#0C6787" class="text-xl mt-4 mr-3" @click="toggleSearch"/>
                        <button type="button" @click="openModal(true)" class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4 ml-auto">
                            <font-awesome-icon icon="fa-solid fa-plus pr" color="#ffffff" /> Add New
                        </button>
                    </div>
                </div>
                <table class="w-full border-2 border-collapse border-gray-300 mt-6 mb-10">
                    <thead class="border bg-content text-white">
                        <!-- columns (head) -->
                        <tr class="border mx-5 p-3 text-white">
                            <td class="prj_id"></td>          
                            <td class="d-none"></td>          
                            <td class="mx-5 py-2 pl-5 text-left border-r-2 border-white thead-title text-white"
                                style="width: 65%;color:white !important">
                                <div class="flex items-center">
                                    <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="sortColumn('prj_name')">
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
                    <draggable v-model="filteredDataProj " tag="tbody" item-key="prj_id" ghost-class="ghost-class" @end="updateProjRank">
                        <template #item="{ element, index }">
                            <tr class="border text-sm mx-5 text-left odd:white even:bg-gray-100 hover:bg-gray-200 cursor-pointer mb-10">
                                <td scope="row" class="px-2 text-center drag-cursor"><font-awesome-icon icon="fa-solid fa-grip-vertical" class="text-xl drag-cursor" color="#9ca3af" /></td>
                                <td class="d-none">{{ element.prj_category }}</td>
                                <td @click="edit_data(element.prj_id)" class="border px-4 py-2">
                                    {{ element.prj_name }}
                                </td>
                                <td @click="edit_data(element.prj_id)" class="border px-4 py-2">
                                    {{ element.prj_yr_start }} - {{ element.prj_yr_end }}
                                </td>
                                <td class="border px-4 py-2">
                                    <button type="button" class="bg-sidebar rounded-full px-3 mx-2" @click="openModal_rr(index,true)">
                                        <font-awesome-icon icon="fa-solid fa-code-branch" class="ml-2 mr-2 text-sm mt-1 cust-bg2" color="#0B6687" />
                                    </button>
                                </td>
                                <td class="border px-4 py-2">
                                    <button type="button" class="bg-sidebar rounded-full px-3 mx-2" @click="openModal_pmf(index,true)">
                                        <font-awesome-icon icon="fa-solid fa-gauge-high" class="ml-2 mr-2 text-sm mt-1 cust-bg2" color="#0B6687" />
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </draggable>
                </table> 
                <p class="text-left text-sm italic d-none" id="msg-rank"></p>
                <p class="text-center text-sm" v-if="showNoRecord">***No record/s found***</p>
            </div>
        </form>
        <!-- modal -->
        <Modal :show="isOpen">
            <div class="rounded-pnl sm\:max-w-4xl">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                            <!-- <label id="ict_proj_type"></label>   -->{{ ict_project_name }}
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
                        <input type="hidden" v-model="frmModICT.ict_proj_id" />
                        <div class="border-b border-gray-400"></div>
                        <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text">Name / Title of ICT Project
                                &nbsp;<span class="text-red-500">*</span></span>
                                <TextInput id="ict_proj_name" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModICT.ict_proj_name" @input="clearError('ict_proj_name','ict_proj')"/>
                                <p v-if="errors_ict.ict_proj_name" class="text-red-500 text-sm text-error">{{ errors_ict.ict_proj_name[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <div class="flex justify-left gap-6 pb-4">
                                <!-- Year From -->
                                <div class="flex-grow md:w-3\/8 relative">
                                    <span class="flex flex-row label-text">Duration
                                        &nbsp;<span class="text-red-500">*</span></span>
                                    <div class="relative">
                                        <VueDatePicker text-input v-model="frmModICT.ict_yr_from" year-picker hide-input-icon class="mt-2 my-1 block w-72 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" 
                                        ref="datepicker" @closed="checkDateFrom('ict_yr_from','ict_yr_to')">
                                            <template #clear-icon="">
                                                <font-awesome-icon icon="fa-solid fa-calendar-days" class="input-slot-image mt-1" />
                                            </template>
                                        </VueDatePicker>
                                    </div>
                                    <p v-if="errors_ict.ict_yr_from" class="text-red-500 text-sm text-error">{{ errors_ict.ict_yr_from[0] }}</p>
                                </div>
                                <!-- Year To -->
                                <div class="flex-grow md:w-3\/6 relative">
                                    <span class="flex flex-row gap-2">
                                        <span class="flex flex-row label-text text-white">-</span>
                                    </span>
                                    <div class="relative">
                                        <VueDatePicker text-input
                                            v-model="frmModICT.ict_yr_to" 
                                            year-picker 
                                            hide-input-icon 
                                            class="mt-2 my-1 block w-72 border-gray-400 w-full rounded-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" 
                                            ref="datepicker" 
                                            @closed="checkDateTo('ict_yr_from','ict_yr_to')"
                                        >
                                            <template #clear-icon="">
                                                <font-awesome-icon icon="fa-solid fa-calendar-days" class="input-slot-image mt-1" />
                                            </template>
                                        </VueDatePicker>
                                    </div>
                                    <p v-if="errors_ict.ict_yr_to" class="text-red-500 text-sm text-error">{{ errors_ict.ict_yr_to[0] }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Objectives
                                &nbsp;<span class="text-red-500">*</span></span>
                                <p class="note-lbl mt-2">
                                    List specific objectives.
                                </p>
                            <TextAreaInput id="ict_objectives" rows="4" type="text" class="mt-2 block w-full border-1 border-gray-400 rounded-md bxs-none"
                                required v-model="frmModICT.ict_objectives" @input="clearError('ict_objectives','ict_proj')"/>
                                <p v-if="errors_ict.ict_objectives" class="text-red-500 text-sm text-error">{{ errors_ict.ict_objectives[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Deliverables
                                &nbsp;<span class="text-red-500">*</span></span>
                                <p class="note-lbl mt-2">
                                  List deliverables (e.g. policies for issuance, trainings to be conducted, covered ISs and DBs, infrastructure, etc.)
                                </p>
                            <TextAreaInput id="ict_deliverables" rows="4" type="text" class="mt-2 block w-full border-1 border-gray-400 rounded-md bxs-none"
                                required v-model="frmModICT.ict_deliverables" @input="clearError('ict_deliverables','ict_proj')" @keydown.enter.prevent="addBullet"/>
                                <p v-if="errors_ict.ict_deliverables" class="text-red-500 text-sm text-error">{{ errors_ict.ict_deliverables[0] }}</p>
                        </div>
                        <div v-show="isCrossAgency">
                           <!-- Lead Agency -->
                          <div class="mt-6 mx-5">
                            <span class="flex flex-row label-text">Lead Agency&nbsp;<span class="text-red-500">*</span></span>
                                <v-select class="my-1 block border-gray-400 w-full rounded-md" id="ict_lead_agency" v-model="frmModICT.ict_lead_agency" :options="agenciesArray"
                                    label="agn_name" :reduce="agn_name => agn_name.agn_id" placeholder="Select Lead Agency" @update:modelValue="clearError('ict_lead_agency', 'ict_proj')"></v-select>
                                <p v-if="errors_ict.ict_lead_agency" class="text-red-500 text-sm text-error">{{ errors_ict.ict_lead_agency[0] }}</p>
                          </div>
                          <!-- Implementing Agencies -->
                          <div class="mt-6 mx-5">
                              <span class="flex flex-row label-text">Implementing Agencies&nbsp;<span class="text-red-500">*</span></span>
                                  <v-select multiple class="my-1 block border-gray-400 w-full rounded-md" id="ict_imp_agencies" v-model="frmModICT.ict_imp_agencies" :options="agenciesArray"
                                      label="agn_name" :reduce="agn_name => agn_name.agn_id" placeholder="Select Implementing Agency" @update:modelValue="checkSelectedValue"></v-select>
                              <p v-if="errors_ict.ict_imp_agencies" class="text-red-500 text-sm text-error">{{ errors_ict.ict_imp_agencies[0] }}</p>
                          </div>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <SecondaryButton class="border-btn text-base mr-4" @click="closeModal()">Cancel</SecondaryButton>
                            <div v-show="!editMode">
                                <PrimaryButton type="button" class="bg-sidebar text-base"
                                    @click="saveICTProject" v-show="!editMode">
                                    Save
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-1" v-show="editMode">
                                <SecondaryButton class="border-del text-base"
                                    @click="delRecord('ict_proj')">
                                    Delete
                                </SecondaryButton>
                                <PrimaryButton type="button" class="bg-sidebar text-base"
                                    @click="saveICTProject">
                                    Update
                                </PrimaryButton>
                            </div>
                        </div>
                    </form>
                </div>  
            </div>
        </Modal>

         <!-- Resource Requirements Modal -->
         <Modal :show="isOpen_rr" maxWidth="custom" bgColor="custom">
            <div class="w-full rounded-lg mx-auto">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md mod-title-text px-5 pt-5 pb-3 flex items-center w-full">
                            <span class="flex-grow text-center">Resource Requirements</span>
                            <button @click="closeModal_rr()">
                                <font-awesome-icon icon="fa-solid fa-xmark" class="text-2xl rounded-full" color="#fff" />
                            </button>
                        </p>
                    </div>
                </div>
                <div class="mt-3 text-gray-700">
                    <form>
                        <div class="border-b border-white"></div>
                        <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-12 ml-10 mr-10 mb-8">
                            <div class="flex items-center justify-between">
                                <!-- Text -->
                                <p class="font-bold text-black mt-5 ml-5">
                                    {{ ict_proj_name_rr }}
                                </p>
                                <!-- Button -->
                                <div class="flex items-center">
                                    <!-- Input Box -->
                                    <button type="button" @click="openModal(true)" class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4 ml-auto">
                                        <font-awesome-icon icon="fa-solid fa-plus pr" color="#ffffff" /> Add New
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>  
            </div>
        </Modal>
        <!-- Performance Measurement Framework Modal -->
        <Modal :show="isOpen_pmf" maxWidth="custom" bgColor="custom">
            <div class="w-full rounded-lg mx-auto">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md mod-title-text px-5 pt-5 pb-3 flex items-center w-full">
                            <span class="flex-grow text-center">Performance Measurement Framework</span>
                            <button @click="closeModal_pmf()">
                                <font-awesome-icon icon="fa-solid fa-xmark" class="text-2xl rounded-full" color="#fff" />
                            </button>
                        </p>
                    </div>
                </div>
                <div class="mt-3 text-gray-700">
                    <form>
                        <div class="border-b border-white"></div>
                        <div class="bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-12 ml-10 mr-10 mb-8">
                            <div class="flex items-center justify-between">
                                <!-- Text -->
                                <p class="font-bold text-black mt-5 ml-5">
                                   {{ ict_proj_name_pmf }}
                                </p>
                                <!-- Button -->
                                <div class="flex items-center">
                                    <!-- Input Box -->
                                    <button type="button" @click="openModal(true)" class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-2xl mt-4 ml-auto">
                                        <font-awesome-icon icon="fa-solid fa-plus pr" color="#ffffff" /> Add New
                                    </button>
                                </div>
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

export default {
  components: {
    PrimaryButton,
    SecondaryButton,
    TextAreaInput,
    TextInput,
    Modal,
    'v-select': VueSelect,
    VueDatePicker,
    draggable
  },
  props: ["data", "errors", "title"],
  data() {
    return {
        ict_project: 0,
        ict_project_name: "Internal ICT Projects",
        ict_proj_name_rr: "",
        ict_proj_name_pmf: "",
        frmModICT: {
          ict_proj_id: 0,
          ict_proj_name: "",
          ict_yr_from: new Date().getFullYear(),
          ict_yr_to: new Date().getFullYear(),
          ict_objectives: "",
          ict_deliverables: "",
          ict_lead_agency: "",
          ict_imp_agencies: [],
        },
        //Modal and validations
        isOpen: false,
        isOpen_rr: false,
        isOpen_pmf: false,
        editMode: false,
        isCrossAgency: false,
        tableData: [],
        editedIndex: -1,
        searchQuery: "",
        searchExpanded: false,
        filteredDataProj: [],
        filteredData: [],
        errors_ict: {},
        agenciesArray: [],
        sortBy: '', 
        sortDir: 'asc', 
        showNoRecord: false,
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
    filterbyType(){
        return this.tableData.filter(item => item.prj_category == this.ict_project);
    }
  },
  methods: {
    getCSRFToken() {
      return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
    },
    updateFilteredDataProj() {
        this.filteredDataProj = this.filteredDataComp;
    },
    checkDateFrom(start, end) {
        if (this.frmModICT[start] > this.frmModICT[end]) {
          this.errors_ict[start] = ['Start Year must be earlier than End Year.'];
        } else {
          this.errors_ict[start] = [''];
          this.errors_ict[end] = [''];
        }
    },
    checkDateTo(start, end) {
        if (this.frmModICT[end] < this.frmModICT[start]) {
          this.errors_ict[end] = ['End Year must be later than Start Year.'];
        } else {
          this.errors_ict[start] = [''];
          this.errors_ict[end] = [''];
        }
    },
    changeICTProject(e){
        var name = e.target.options[e.target.options.selectedIndex].text;
        var value = e.target.options[e.target.options.selectedIndex].value;
        this.ict_project_name = name;
        this.filteredDataProj = this.filterbyType;
        this.showNoRecord = false;
    },
    triggerSelectChange() {
        const selectElement = this.$refs.ictProjectSelect;
        // Create a mock event object to pass to the method
        const event = {
            target: selectElement
        };
        // Call the changeICTProject method directly
        this.changeICTProject(event);
    },
    openModal: function () {
        this.def_del();
        this.showHiddenFields(this.ict_project);
        this.isOpen = true;
    },
    //Fetch details of ICT project to be updated
    edit_data: function (id) {
        this.editMode = true;
        axios
        .get("/get-info-proj/" + id)
        .then((res) => {
            res.data.forEach((item) => {
                // Map each item to a new object with desired property names
                this.frmModICT = {
                    ict_proj_id: id,
                    ict_proj_name: item.prj_name,
                    ict_yr_from: item.prj_yr_start,
                    ict_yr_to: item.prj_yr_end,
                    ict_objectives: item.prj_objectives,
                    ict_deliverables: item.prj_deliverables,
                    ict_lead_agency: item.prj_lead_agn_id,
                };
                const imp_agns = item.prj_implmnt_agncy.split(',');
                const imp_agns_with_names = imp_agns.map(agn_id => {
                    const agency = this.agenciesArray.find(agn => agn.agn_id === parseInt(agn_id));
                    //console.log("Agency Object:", agency);
                    return agency ? { agn_id: agency.agn_id, agn_name: agency.agn_name } : null;  // If agency is found, return its name    
                });
                // Setting the selected agencies in the v-model
                this.frmModICT.ict_imp_agencies = imp_agns_with_names.filter(Boolean); // Filtering out any empty strings
                this.check_type(item.prj_category);
                this.showHiddenFields(item.prj_category);
            });
            this.isOpen = true;
        })
        .catch((error) => {
            console.error('Error fetching IS data:', error);
        });
    },
    //Show hidden fields
    showHiddenFields(value) {
        if(value == 2){
            return this.isCrossAgency = true;
        }else{
            return this.isCrossAgency = false;
        }
    },
    openModal_rr: function (index) {
        const record = this.tableData[index];
        const prj_category = this.check_type(record.prj_category);
        this.ict_proj_name_rr = prj_category.slice(0, -1) + ': ' + record.prj_name;
        this.isOpen_rr = true;
    },
    openModal_pmf: function (index) {
        const record = this.tableData[index];
        const prj_category = this.check_type(record.prj_category);
        this.ict_proj_name_pmf = prj_category.slice(0, -1) + ': ' + record.prj_name;
        this.isOpen_pmf = true;
    },
    closeModal() {
      this.isOpen = false;
      this.resetModalFields();
      this.editMode = false;
    },
    closeModal_rr() {
      this.isOpen_rr = false;
      this.editMode = false;
    },
    closeModal_pmf() {
      this.isOpen_pmf = false;
      this.editMode = false;
    },
    resetModalFields() {
      this.frmModICT = {
        ict_proj_id: 0,
        ict_proj_name: "",
        ict_yr_from: new Date().getFullYear(),
        ict_yr_to: new Date().getFullYear(),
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
    //Check ICT Project type
    check_type(value){
        return this.ict_project_name = (value == '0') ? 'Internal ICT Projects' : (value == '1') ? 'Grants-In-Aid (GIA) Projects' : 'Cross-Agency ICT Projects';
    },
    addBullet() {
      // Add a bullet point at the end of the current text followed by a newline
      this.frmModICT.ict_deliverables += '\n\u2022 ';
    },
    async saveICTProject() {
      try {
        const formData = new FormData();
        for (const key in this.frmModICT) {
            if(this.frmModICT[key]){
                formData.append(key, this.frmModICT[key]);  
            } 
        }
        formData.append('ict_proj_id', this.frmModICT.ict_proj_id ?? 0);
        formData.append('ict_project', this.ict_project);
        const response = await axios.post('/store-ict-project', formData, {
            headers: {
                "X-CSRF-TOKEN": this.getCSRFToken(),
            }
        });
        //console.log(formData.toString());
        if (response.data.status === 'validation') {
            // Update errors object with validation errors
            this.errors_ict = response.data.errors;
        } else if (response.data.status === 'failed') {
            // Handle other failure cases, if any
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: response.data.error,
            });
        } else {
            //ICT Project type
            const proj_type = (this.ict_project == '0') ? 'Internal' : (this.ict_project == '1') ? 'Grants-In-Aid (GIA)' : 'Cross-Agency';
            // Success case
            Swal.fire({
                icon: 'success',
                title: proj_type + ' ICT Project added successfully.',
                confirmButtonColor: '#0c6bcb',
            }).then(() => {
                //Display to table ict projects
                this.closeModal();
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
    },
    //Get ICT PRojects List
    async getICTProjects() {
        await axios
            .get("/get-ict-projects")
            .then((res) => {
                this.tableData = res.data;
                // this.filterbyProjType(this.ict_project);
                //console.log(res.data);
            })
            .catch();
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
    //   const query = this.searchQuery.toLowerCase();
    //   this.filteredData = this.tableData.filter((item) => item.prj_name.toLowerCase().includes(query));
        this.filteredDataComp;
        this.showNoRecord = this.filteredDataComp.length === 0;
    },
    clearError(field, frm) {
        if(frm == 'ict_proj'){
            // Check if the field is not empty
            if (this.frmModICT[field]) {
                // Clear error for a specific field
                this.errors_ict[field] = null;
            } else {
                // If the field is empty, show the error message again
                this.errors_ict[field] = ['This field is required.'];
            }
        }else{
           
        }  
    },
    checkSelectedValue(value) {
        if (value.length > 0) {
            // Extract the relevant property from the object (e.g., id)
            this.errors_ict.ict_imp_agencies  = [''];
        }else{
            this.errors_ict.ict_imp_agencies  = ['This field is required.'];
        }
    },
    //Delete record for ICT Project
    delRecord(type){
        const val_id = type === 'ict_proj' ? this.frmModICT.ict_proj_id : 0;//insert other id values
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
                    //Delete from the database if entry is from existing
                    if(val_id){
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
                                // Handle success
                                if(type == 'ict_proj'){
                                        this.getICTProjects();
                                        this.closeModal();
                                }else{
                                    //    
                                }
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
    def_del(){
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
            const tableRowValues = this.filteredDataProj.map((row, index) => ({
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
   },
    watch: {
        filteredDataComp(newVal) {
            this.filteredDataProj = newVal;
            //console.log(this.filteredDataProj);
        }
    },
    mounted(){
        this.loadAgencies();
        this.getICTProjects();
        this.def_del();
        this.filteredData = this.tableData;
        this.filteredDataProj = this.filterbyType;
    }
};
</script>