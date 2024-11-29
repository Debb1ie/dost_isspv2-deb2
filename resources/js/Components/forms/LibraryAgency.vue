<template>
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <Modal :show="isOpen">
            <div class="rounded-pnl sm\:max-w-4xl overflow-auto">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                             Agency / Institution
                            <button @click="closeModal()">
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
                            <span class="flex flex-row label-text">Agency Logo</span>
                            <FileUpload ref="img_file" class="bg-transparent overflow-hidden small-upload" :initial-value="agn_logo" @file-selected="handleFileSelected"
                            :iconSize="'22px'"       
                            :textSize="'13px'"      
                            :buttonSize="'12px'"    
                            :buttonPadding="'4px 8px'" 
                            :deleteIconSize="'10px'"
                            :iconMarginTop="'10px'"
                            :fileNameMarginTop="'5px'"
                            :dragTextMarginTop="'5px'"
                            :orTextMarginTop="'5px'"
                            :buttonMarginTop="'10px'"
                            :fileSizeMarginTop="'8px'"
                            :deleteIconMarginTop="'2px'"  />
                            <p v-if="errors.agn_logo" class="text-red-500 text-sm mt-1 text-error">{{ errors.agn_logo[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Agency Name</span>
                            <TextInput id="agn_name" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModal.agn_name" @input="clearError('agn_name')"/>
                                <p v-if="errors.agn_name" class="text-red-500 text-sm text-error">{{ errors.agn_name[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Alias <i>(short name)</i></span>
                            <TextInput id="agn_code" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none uppercase"
                                    required v-model="frmModal.agn_code" @input="clearError('agn_code')"/>
                                <p v-if="errors.agn_code" class="text-red-500 text-sm text-error">{{ errors.agn_code[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Agency Group</span>
                            <select name="agn_group" id="agn_group" @change="clearError('agn_group')"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md" v-model="frmModal.agn_group">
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
                                    required v-model="frmModal.agn_website" @input="isValidUrl"/>
                                <p v-if="errors.agn_website" class="text-red-500 text-sm text-error">{{ errors.agn_website[0] }}</p>
                        </div>
                        <div class="flex justify-between mt-10 mx-5">
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row label-text">Name of Agency Head</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="agn_head_fname" type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none" required
                                        v-model="frmModal.agn_head_fname" @input="clearError('agn_head_fname')" placeholder="First Name"/>
                                </div>
                                <p v-if="errors.agn_head_fname" class="text-red-500 text-sm text-error">{{ errors.agn_head_fname[0] }}</p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="agn_head_mi" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none uppercase"
                                    max:8 v-model="frmModal.agn_head_mi" placeholder="M.I."/>
                                </div>
                                <p v-if="errors.agn_head_mi" class="text-red-500 text-sm text-error">{{ errors.agn_head_mi[0] }}</p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="agn_head_lname" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    required v-model="frmModal.agn_head_lname" @input="clearError('agn_head_lname')" placeholder="Surname"/>
                                </div>
                                <p v-if="errors.agn_head_lname" class="text-red-500 text-sm text-error">{{ errors.agn_head_lname[0] }}</p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row text-white label-text">-</span>
                                <div class="mt-0 flex justify-between">
                                    <TextInput id="agn_head_sfx" type="text"
                                    class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none"
                                    v-model="frmModal.agn_head_sfx" placeholder="Suffix"/>
                                </div>
                                <p v-if="errors.agn_head_sfx" class="text-red-500 text-sm text-error">{{ errors.agn_head_sfx[0] }}</p>
                            </div>
                        </div>
                        <div class="border-b border-gray-400 mt-8"></div>
                        <!-- save and update button -->
                        <div class="mt-8 flex flex-row justify-end">
                            <div class="flex flex-row gap-1" v-show="!editMode">
                                <SecondaryButton class="border-btn text-base no_spacing" @click="closeModal()">Cancel</SecondaryButton> 
                            </div>
                            <div class="flex flex-row gap-1" v-show="editMode">
                                <SecondaryButton class="border-btn text-base no_spacing"
                                    @click="delRecord">
                                    Delete
                                </SecondaryButton>
                            </div>
                            <PrimaryButton type="button" class="bg-sidebar text-base no_spacing"
                                @click="saveAgency">
                                Save
                            </PrimaryButton>
                        </div>
                    </form> 
                </div>
            </div>
        </Modal>

        <div class="mt-6 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mb-4 mr-4 ml-4">
            <div class="">
                <div class="flex flex-row justify-between p-5">
                    <div class="relative">
                        <input @input="agencyTable.search(searchQuery)" v-model="searchQuery" type="text" placeholder="Search..."
                            class="btn-circular h-10 px-5 pr-1 text-sm focus:outline-none square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] search-width" />
                        <button type="submit" class="absolute left-0 top-0 mt-2 ml-3 text-white">
                            <font-awesome-icon icon="fa-solid fa-magnifying-glass" color="white" />
                        </button>
                    </div>

                    <button type="submit" class="btn-circular square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" @click="openModal(true)">
                        <div class="flex flex-row justify-center items-center gap-2">
                            <font-awesome-icon icon="fa-solid fa-plus" class="text-xl" />
                            <span>Add New</span>
                        </div>
                    </button>
                </div>
            </div>
            <!-- table -->
            <div class = "max-h-[500px] overflow-y-auto mb-6 mr-6 " v-infinite-scroll="agencyTable.loadMore">
                <table class="w-full table-auto border border-collapse ">
                    <thead class="border bg-container z-10 sticky top-[-1px]">
                        <tr class="border mx-5 text-left">
                            <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                <div class="flex items-center">
                                    <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="agencyTable.sortColumn('agn_code')">
                                        <!-- Render both up and down arrows -->
                                        <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                        <span class="hover:text-gray-500">▼</span>
                                    </div>
                                    <div class="text-left">AGENCY CODE</div>
                                </div>
                            </td>
                            <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                <div class="flex items-center">
                                    <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="agencyTable.sortColumn('agn_name')">
                                        <!-- Render both up and down arrows -->
                                        <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                        <span class="hover:text-gray-500">▼</span>
                                    </div>
                                    <div class="text-left">AGENCY / INSTITUTION</div>
                                </div>
                            </td>
                            <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                AGENCY HEAD
                            </td>
                            <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                OFFICIAL WEBSITE LINK
                            </td>
                        </tr>
                    </thead>
                    <template v-if="agencyTable.data.value.length > 0">
                        <tbody>
                            <tr v-for="(row,index) in agencyTable.data.value" :key="row.agn_id"
                                class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200 text-sm"
                                @click="edit_data(index)">
                                <td class="border px-4 py-2">
                                    {{ row.agn_code }}
                                </td>
                                <td class="border px-4 py-2 truncate-text">
                                    {{ row.agn_name }}
                                </td>
                                <td class="border px-4 py-2">
                                    {{ row.agn_head_fname }} {{ row.agn_head_mi }} {{ row.agn_head_lname }} {{ row.agn_head_sfx }}
                                </td>
                                <td class="border px-4 py-2">
                                    {{ row.agn_website }}
                                </td>
                            </tr>
                        </tbody>
                    </template>
                    <template v-else-if="agencyTable.checker.value == true && agencyTable.loading_stat.value != ''">
                        <tr>
                            <td colspan="4"
                                class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                            Loading data...</td>
                        </tr>
                    </template>
                    <template v-else-if="agencyTable.checker.value == false">
                        <tr>
                            <td colspan="4"
                                class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                No data to display.</td>
                        </tr>
                    </template>
                    <!-- loading screen -->
                    <div v-if="isLoading == true" class = "loading-screen">
                        <div class="loadingio-spinner-ellipsis-2by998twmg8"><div class="ldio-yzaezf3dcmj">
                            <div></div><div></div><div></div><div></div><div></div>
                        </div></div>
                    </div>
                </table>
            </div>
        </div>
    </div>
</template>
<script>
import { ref } from "vue";
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import FileUpload from "../FileUpload.vue";
import Modal from "../Modal.vue";
import TextInput from "../TextInput.vue";
import Swal from "sweetalert2";

import { vInfiniteScroll } from '@vueuse/components'
import { useTableData } from "../composables/tables.js";

export default {
    // for composable components
    setup(){
        const agencyTable  = useTableData('/get-agencies-with-pagination', 'agn_code');
        //alert(agencyTable.loading_stat.value);
        return {agencyTable};
    },
    directives: {
        'infinite-scroll': vInfiniteScroll
    },
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        Modal,
        FileUpload
    },
    props: ["data", "errors", "title"],
    beforeMount() {

    },
    data() {
        return {
            frmModal: {
                agn_id: 0,
                agn_name: "",
                agn_alias: "",
                agn_group: "",
                agn_website: "",
                agn_head_fname: "",
                agn_head_mi: "",
                agn_head_lname: "",
                agn_head_sfx: "",
            },
            errors: {},
            editMode: false,
            isOpen: false,
            tableData: [],
            sortBy: 'agn_id', 
            sortDir: 'asc', 
            searchQuery: "",
            keyTable: 0,
            apiRoute: '/get-agency-list',
            columns: {
                'AGENCY CODE': 'agn_code',
                'AGENCY / INSTITUTION': 'agn_name',
                'AGENCY HEAD': ['agn_head_fname', 'agn_head_mi', 'agn_head_lname', 'agn_head_sfx'],
                'OFFICIAL WEBSITE LINK': 'agn_website',
            },
            sortableColumns: ['AGENCY CODE', 'AGENCY / INSTITUTION'],
            tableRowID: 'agn_id',
            isLoading: true,
            file_logo: null,
            agn_logo: '',
        };
    },

    computed: {
        //
        filteredData() {
            if (!this.searchQuery) {
                return this.tableData;
            } else {
                const searchLower = this.searchQuery.toLowerCase();
                return this.tableData.filter(row =>
                    row.agn_code.toLowerCase().includes(searchLower) ||
                    row.agn_name.toLowerCase().includes(searchLower) ||
                    row.agn_head_fname.toLowerCase().includes(searchLower) ||
                    row.agn_head_lname.toLowerCase().includes(searchLower) ||
                    row.agn_website.toLowerCase().includes(searchLower) 
                );
            }
        },
    },
    methods: {
        getCSRFToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        },
        openModal: function () {
            this.isOpen = true;
        },
        closeModal: function () {
            this.isOpen = false;
            this.reset();
            this.editMode = false;
        },
        reset(){
            this.frmModal = {
                agn_id: 0,
                agn_name: "",
                agn_alias: "",
                agn_group: "",
                agn_website: "",
                agn_head_fname: "",
                agn_head_mi: "",
                agn_head_lname: "",
                agn_head_sfx: "",
            };
            this.file_logo = null;
            this.agn_logo = "";
            this.errors = {};
            this.editMode = false;
        },
        handleFileSelected(file) {
            this.file_logo = file; // Store the selected file in the parent component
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
        filterTable() {
            this.keyTable += 1;
            // this.filteredData;
        },
        clearError(field) {
            // Check if the field is not empty
            if (this.frmModal[field]) {
                // Clear error for a specific field
                this.errors[field] = null;
            } else {
                // If the field is empty, show the error message again
                this.errors[field] = ['This field is required.'];
            }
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
                this.clearError('agn_website');
            } 
        },
        //Get ICT PRojects List
        async getAgencyList() {
            await axios
                .get("/get-agency-list")
                .then((res) => {
                    this.tableData = res.data;
                    this.isLoading = false;
                })
                .catch();
        },
        //Edit agency record
        edit_data(index) {
            this.editMode = true;
            const record = this.agencyTable.data.value[index];
            this.frmModal = {
                agn_id : record.agn_id,
                agn_code : record.agn_code,
                agn_name : record.agn_name,
                agn_group : record.agn_group,
                agn_website : record.agn_website,
                agn_head_fname : record.agn_head_fname,
                agn_head_mi : record.agn_head_mi ?? null,
                agn_head_lname : record.agn_head_lname,
                agn_head_sfx : record.agn_head_sfx ?? null,
            };
            this.agn_logo = record.agn_logo ?? null;
            this.isOpen = true;
        },
        //Save Agency record
        async saveAgency() {
            try {
                this.isLoading = true;
                const formData = new FormData();
                
                // Append additional fields from frmAgency object
                for (const key in this.frmModal) {
                    formData.append(key, this.frmModal[key]); 
                }
                formData.append('agn_logo', this.file_logo === undefined || this.file_logo === null || this.file_logo === '' ? '' : this.file_logo);
                const msg = this.editMode === false ? 'added' : 'updated';
                const response = await axios.post('/store-agency', formData, {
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
                        title: 'Agency / Institution ' + msg + ' successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        this.closeModal();
                        this.isLoading = true;
                        //Display to table ict projects
                        this.getAgencyList();
                        this.agencyTable.resetTable();
                        this.filterTable();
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
        //Delete agency record
        async delRecord(){
            try{
                this.isLoading = true;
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

                if (result.isConfirmed && this.frmModal.agn_id) {
                    // Check for any existing entry in other tables
                    const response = await axios.get('/check-existing-agency/' + this.frmModal.agn_id, {
                        headers: {
                            "X-CSRF-TOKEN": this.getCSRFToken(),
                        }
                    });

                    if (response.data.status === 'hasExistingRecord') {
                        const confirmDeactivation = await Swal.fire({
                            title: "This field is being referenced to another table/s and has existing record in the database.",
                            text: "Are you sure you want to deactivate this record?",
                            icon: "warning",
                            showCancelButton: true,
                            confirmButtonColor: "#ea0606",
                            cancelButtonColor: "#8392ab",
                            confirmButtonText: "Delete",
                            cancelButtonText: "Cancel",
                            reverseButtons: true,
                            focusCancel: true,
                        });

                        if (confirmDeactivation.isConfirmed) {
                            const response = await fetch('/del-agency/' + this.frmModal.agn_id, {
                                method: "DELETE",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": this.getCSRFToken(),
                                },
                            });

                            if (!response.ok) {
                                throw new Error("Network response was not ok");
                            }

                            await Swal.fire({
                                icon: 'success',
                                title: 'Agency / Institution deactivated successfully.',
                                confirmButtonColor: '#0c6bcb',
                            });
                            this.closeModal();
                            this.isLoading = false;
                            this.getAgencyList();
                            this.agencyTable.resetTable();
                            this.filterTable();
                        }
                    } else {
                        await Swal.fire({
                            icon: 'success',
                            title: 'Agency / Institution deleted successfully.',
                            confirmButtonColor: '#0c6bcb',
                        });
                        this.closeModal();
                        this.isLoading = true;
                        this.getAgencyList();
                        this.agencyTable.resetTable();
                        this.filterTable();
                    }
                }
            } catch (error) {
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
    mounted(){
        this.getAgencyList();
    }
};
</script>
