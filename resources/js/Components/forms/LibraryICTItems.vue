<template>
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <Modal :show="isOpen">
            <div class="rounded-pnl sm\:max-w-4xl overflow-auto">
                <div>
                    <div>
                        <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                             ICT Item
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
                            <input type="hidden" v-model="frmModal.itm_id"/>
                            <span class="flex flex-row label-text">Item Category</span>
                                <v-select class="my-1 block border-gray-400 w-full rounded-md" id="itm_category" v-model="frmModal.itm_category" :options="itemCategories"
                                    label="cat_name" :reduce="cat_name => cat_name.cat_id" @update:modelValue="clearError('itm_category')"></v-select>
                                <p v-if="errors.itm_category" class="text-red-500 text-sm text-error">{{ errors.itm_category[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text mb-1">Allotment Class</span>
                            <p class="text-xs text-gray-500 mb-2">Classify the item into Allotment Class</p>
                            <select name="rr_allot_class" id="rr_allot_class" disabled
                                    class="my-1 block w-72 border-gray-400 w-full rounded-md"
                                    v-model="frmModal.itm_class">
                                    <option value="1">
                                        Capital Outlay
                                    </option>
                                    <option value="2">
                                        Maintenance and Other Operating Expenses
                                    </option>
                            </select>
                            <p v-if="errors.itm_class" class="text-red-500 text-sm text-error">{{
                                errors.itm_class[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Parent Item</span>
                                <v-select class="my-1 block border-gray-400 w-full rounded-md" id="itm_parent" v-model="frmModal.itm_parent" :options="itemsList"
                                    label="itm_name" :reduce="itm_name => itm_name.itm_id" @update:modelValue="clearError('itm_parent')"></v-select>   
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Item Name</span>
                            <TextInput id="itm_name" type="text"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none" required
                                        v-model="frmModal.itm_name" @input="clearError('itm_name')"/>
                            <p v-if="errors.itm_name" class="text-red-500 text-sm text-error">{{ errors.itm_name[0] }}</p>
                        </div>
                        <div class="mt-5 mx-5">
                            <span class="flex flex-row label-text">Item Specifications</span>
                            <TextAreaInput id="itm_desc" rows="4" type="text" class="mt-2 block w-full border-1 border-gray-400 rounded-md bxs-none"
                                v-model="frmModal.itm_desc"/>        
                        </div>
                        <div class="flex justify-between mt-10 mx-5">
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row label-text">Estimated Cost</span>
                                <div class="mt-0 flex justify-between">
                                    <input id="itm_cost"
                                        class="my-1 block w-72 h-10 border-gray-400 w-full rounded-md bxs-none" placeholder="in Peso (₱)"
                                        v-model="frmModal.itm_cost" @input="handleInput($event, 'itm_cost')" @blur="formatAmount('itm_cost')"/>
                                </div>
                                <p v-if="errors.itm_cost" class="text-red-500 text-sm text-error">{{ errors.itm_cost[0] }}</p>
                            </div>
                            <div class="w-16"></div>
                            <div class="w-full md:w-3\/6">
                                <span class="flex flex-row label-text">Unit of Measure</span>
                                <div class="mt-0 flex justify-between">
                                    <v-select single taggable push-tags @update:modelValue="checkSelectedValue" class="h-10 my-1 block border-gray-400 w-full rounded-md" v-model="frmModal.itm_unit" :options="unitsArray"
                                    label="itm_unit" placeholder="Select Unit"></v-select>
                                </div>
                                <p v-if="errors.itm_unit" class="text-red-500 text-sm text-error">{{ errors.itm_unit[0] }}</p>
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
                                @click="saveItem">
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
                        <input @input="ICTItemsTable.search(searchQuery)" v-model="searchQuery" type="text" placeholder="Search..."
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
            <div class = "max-h-[500px] overflow-y-auto mb-6 mr-6 " v-infinite-scroll="ICTItemsTable.loadMore">
                <table class="w-full table-auto border border-collapse">
                    <thead class="border bg-container  z-10 sticky top-[-1px]">
                        <tr class="border mx-5 text-left">
                            <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                <div class="flex items-center">
                                    <div class="flex flex-col gap-0 mr-1" style="cursor:default" @click="ICTItemsTable.sortColumn('itm_name')">
                                        <!-- Render both up and down arrows -->
                                        <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                                        <span class="hover:text-gray-500">▼</span>
                                    </div>
                                    <div class="text-left">ICT ITEM</div>
                                </div>
                            </td>
                            <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                ESTIMATED COST PER UOM
                            </td>
                            <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title">
                                SPECIFICATIONS
                            </td>
                        </tr>
                    </thead>
                    <template v-if="ICTItemsTable.data.value.length > 0">
                        <tbody>
                            <tr v-for="(row,index) in ICTItemsTable.data.value" :key="row.itm_id"
                                class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200 text-sm"
                                @click="edit_data(index)">
                                <td class="border px-4 py-2">
                                    {{ row.itm_name }}
                                </td>
                                <td class="border px-4 py-2">
                                    ₱ {{ formatCurrency(calculateEstimatedCost(index)) }} / {{ row.itm_unit }}
                                </td>
                                <td v-if="row.itm_desc" class="border px-4 py-2 truncate-text">
                                    {{ row.itm_desc }}
                                </td>
                                <td v-else class="border px-4 py-2 truncate-text">
                                    -
                                </td>
                            </tr>
                        </tbody>
                    </template>
                    <template v-else-if="ICTItemsTable.checker.value == true && ICTItemsTable.loading_stat.value != ''">
                        <tr>
                            <td colspan="4"
                                class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                Loading data...</td>
                        </tr>
                    </template>
                    <template v-else-if="ICTItemsTable.checker.value == false">
                        <tr>
                            <td colspan="4"
                                class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                No data to display.</td>
                        </tr>
                    </template>
                </table>
            </div>
        </div>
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
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import Modal from "../Modal.vue";
import TextInput from "../TextInput.vue";
import Swal from "sweetalert2";
import VueSelect from "vue-select";

import { vInfiniteScroll } from '@vueuse/components' 
import { useTableData } from "../composables/tables.js";

export default {
    setup(){
        const ICTItemsTable  = useTableData('/get-items', 'itm_name');
        return {ICTItemsTable};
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
        'v-select': VueSelect,
    },
    props: ["data", "errors", "title"],
    beforeMount() {

    },
    data() {
        return {
            frmModal: {
                itm_id: 0,
                itm_name: "",
                itm_parent: "",
                itm_category: "",
                itm_cost: "",
                itm_desc: "",
                itm_unit: "",
                itm_class: "",
            },
            itemCategories: [],
            itemsList: [],
            errors: {},
            editMode: false,
            isOpen: false,
            tableData: [],
            sortBy: 'itm_id', 
            sortDir: 'asc', 
            searchQuery: "",
            unitsArray: [], 
            keyTable: 0,
            apiRoute: '/get-items',
            columns: {
                'ICT ITEM': 'itm_name',
                'ESTIMATED COST PER UOM': (row) =>{
                    const itemCostDate = new Date(row.itm_cost_date);
                    const currentDate = new Date();
                    const years = currentDate.getFullYear() - itemCostDate.getFullYear();
                    const months = currentDate.getMonth() - itemCostDate.getMonth();
                    const age = years - (months < 0 ? 1 : 0);
                    const interest_rate = 0.2;
                    const estimatedCost = row.itm_cost * Math.pow((1 + interest_rate), age);

                    const formatter = new Intl.NumberFormat('en-PH', {
                        style: 'currency',
                        currency: 'PHP'
                    });
                    return "₱" + formatter.format(estimatedCost).substring(1) + " / " + row.itm_unit;
                },
                'SPECIFICATIONS': 'itm_desc',
            },
            sortableColumns: ['ICT ITEM'],
            tableRowID: 'itm_id',
            isLoading: true
        };
    },

    computed: {
        filteredData() {
            if (!this.searchQuery) {
                return this.tableData;
            } else {
                const searchLower = this.searchQuery.toLowerCase();
                return this.tableData.filter(row =>
                    row.itm_name.toLowerCase().includes(searchLower) ||
                    row.itm_cost.toLowerCase().includes(searchLower) ||
                    row.itm_unit.toLowerCase().includes(searchLower) ||
                    row.itm_desc.toLowerCase().includes(searchLower)
                )
            }
        }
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
                itm_id: 0,
                itm_name: "",
                itm_parent: "",
                itm_category: "",
                itm_cost: "",
                itm_desc: "",
                itm_unit: "",
                itm_class: "",
            };
            this.errors = {};
            this.editMode = false;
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
            this.keyTable++;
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
        handleInput(event, field) {
            let value = event.target.value;
            let cleanedValue = value.replace(/[^0-9.]/g, '');
            // Validate the cleaned value to ensure it's a valid number format
            const isValidNumber = cleanedValue === '' || /^[0-9]*\.?[0-9]*$/.test(cleanedValue);
            const isValidNumber2 = !isNaN(value) || !isNaN(parseFloat(value)) || /^(\d*\.?\d*)$/.test(value);
            if (value === '') {
                // Show error if the field is empty
                this.errors[field] = ['This field is required.'];
            }else if (isValidNumber && isValidNumber2) {
                this.errors[field] = [];
                if(!isValidNumber2){
                    this.errors[field] = ['Invalid input!'];  
                }
            } else {
                // Set an error if the cleaned value is not a valid number format
                this.errors[field] = ['Invalid input!'];
            }
            //alert(isValidNumber + '-' + isValidNumber2);
            if(cleanedValue > 50000){
                this.frmModal.itm_class = 1;// CO
            }else if(cleanedValue > 0 && cleanedValue < 50000){
                this.frmModal.itm_class = 2;// MOOE
            }else{
                this.frmModal.itm_class = '';//none by default
            }
            // Update the model value
            this.frmModal[field] = cleanedValue;
        },
        formatAmount(field) {
            if (!this.frmModal[field]) {
                return;
            }
            const value = parseFloat(this.frmModal[field].replace(/,/g, ''));
            const roundedValue = value.toFixed(2);
            const formattedValue = parseFloat(roundedValue).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            this.frmModal[field] = formattedValue;
            this.errors.itm_cost = null;
        },
        formatCurrency(value) {
             // Assuming itm_cost is a number representing the cost in PHP
            const formatter = new Intl.NumberFormat('en-PH', {
                style: 'currency',
                currency: 'PHP'
            });
            return formatter.format(value).substring(1);
        },
        checkSelectedValue(value) {
            if (value !== null && value !== 'null' && value !== '') {
                this.errors.itm_unit  = [''];
                this.frmModal.itm_unit = value;
            }else{
                this.frmModal.itm_unit = '';
                this.errors.itm_unit  = ['This field is required.'];
            }
        },
        //Get ICT PRojects List
        calculateEstimatedCost(index) {
            const item = this.ICTItemsTable.data.value[index];
            const itemCostDate = new Date(item.itm_cost_date);
            const currentDate = new Date();
            const years = currentDate.getFullYear() - itemCostDate.getFullYear();
            const months = currentDate.getMonth() - itemCostDate.getMonth();
            const age = years - (months < 0 ? 1 : 0);
            const interest_rate = 0.2;
            const estimatedCost = item.itm_cost * Math.pow((1 + interest_rate), age);
            return estimatedCost;
        },

        //Edit agency record
        edit_data(index) {
            this.editMode = true;
            const record = this.ICTItemsTable.data.value[index];
            const value = this.calculateEstimatedCost(index);
            const roundedValue = value.toFixed(2);
            const formattedValue = parseFloat(roundedValue).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            this.frmModal = {
                itm_id : record.itm_id,
                itm_category : record.itm_cat_id,
                itm_parent : record.itm_itm_id,
                itm_name : record.itm_name,
                itm_desc : record.itm_desc,
                itm_cost : formattedValue,
                itm_unit : record.itm_unit,
                itm_class : record.itm_class,
            };
            this.isOpen = true;
                                
            // Ensure that the selected itm_unit value is correctly set in the <v-select> component
            // Find the index of the selected itm_unit in unitsArray
            const unitIndex = this.unitsArray.findIndex(unit => unit.itm_unit === record.itm_unit);
            // If the selected itm_unit is found, set it as the selected value in frmModal
            if (unitIndex !== -1) {
                this.frmModal.itm_unit = this.unitsArray[unitIndex];
            }
        },
        //Save Item record
        async saveItem() {
            try {
                this.isLoading = true;
                const msg = this.editMode === false ? 'added' : 'updated';
                //alert(this.frmModal.itm_unit);
                if (typeof this.frmModal.itm_unit === 'object' && this.frmModal.itm_unit !== null) {
                    // Extract the relevant property from the object (e.g., id)
                    this.frmModal.itm_unit = this.frmModal.itm_unit.itm_unit; 
                }else if(this.frmModal.itm_unit !== null && this.frmModal.itm_unit !== 'null' && this.frmModal.itm_unit !== 'undefined'){
                    this.frmModal.itm_unit = this.frmModal.itm_unit; 
                }else{
                    this.frmModal.itm_unit = '';
                }
                const formData = new FormData();
                for (const key in this.frmModal) {
                    if(this.frmModal[key]){
                        formData.append(key, this.frmModal[key]);  
                    }else{
                        formData.append(key, '');  
                    }
                }
                const response = await axios.post('/store-item', formData, {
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
                        title: 'ICT Item '+ msg +' successfully.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        //Display to table ict projects
                        this.closeModal();
                        this.isLoading = true;
                        this.ICTItemsTable.resetTable();
                        this.loadItems();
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
        //Delete record for ICT Project
        delRecord(){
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
                    if(this.frmModal.itm_id){
                        try {
                            fetch('/del-item/' + this.frmModal.itm_id, {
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
                                Swal.fire({
                                    icon: 'success',
                                    title: 'ICT Item deleted successfully.',
                                    confirmButtonColor: '#0c6bcb',
                                }).then(() => {
                                    this.closeModal();
                                    this.isLoading = true;
                                    this.ICTItemsTable.resetTable();
                                    this.loadItems();
                                    this.filterTable();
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
        //Load items list
        async loadItems() {
            try {
                const response = await fetch("/get-itemList");
                const itemList = await response.json();
                // Map item names to array of objects with label and value properties
                this.itemsList = itemList.map(item => ({
                    itm_id: item.itm_id,
                    itm_name: item.itm_name
                }));
                // Map item units to array of objects with label and value properties
                // Get unique item units using Set to eliminate duplicates
                const uniqueUnits = [...new Set(itemList.map(item => item.itm_unit))];

                // Map unique item units to an array of objects with label and value properties
                this.unitsArray = uniqueUnits.map(unit => ({
                    itm_unit: unit
                }));
            } catch (error) {
                console.error(error);
            }
            finally {
                this.isLoading = false;
            }
        },
        //Load items list
        async loadCategories() {
            try {
                const response = await fetch("/get-categories");
                const catList = await response.json();
                // Map sysList to array of objects with label and value properties
                this.itemCategories = catList.map(item => ({
                    cat_id: item.cat_id,
                    cat_name: item.cat_name
                }));
            } catch (error) {
                console.error(error);
            }
        },
    },
    mounted(){
        this.loadItems();
        this.loadCategories();
    }
};
</script>
