<template>
    
    <Modal :show="isOpen">

        <div class="">
            <div>
                <div>
                    <p class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between">
                        INTERNAL ICT PROJECTS
                        <button
                            @click="closeModal()">
                            <div>
                                <font-awesome-icon 
                                    icon="fa-solid fa-circle-xmark"
                                    class="text-xl rounded-full"
                                    style="color:#ffffff"
                                />
                            </div>
                        </button>
                    </p>
                    <i>
                            <p
                                class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5"
                            >
                                Fill-in Instructions:<br />
                                - Write the name/title of the ICT project to be described.<br />
                                - List specific objectives.<br />
                                - Indication duration of project. <br />
                                - List deliverables (e.g. for issuance, trainings to be conducted,
                                covered ISs and DBs identified in IS strategy, infrastructure, etc.)
                            </p>
                        </i>
                    <div class="m-5 text-gray-700">
                        <form @submit.prevent="submit">
                            <div class="">
                                <div class="m-5">
                                    <p class="font-bold">
                                        Name/Title <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <TextAreaInput
                                            id="internal_name"
                                            type="text"
                                            class="my-1 block w-full"
                                            required
                                            v-model="form.internal_name"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    </div>
                                </div>
                                
                                <div class="m-5">
                                    <p class="font-bold">
                                        Objectives
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between">
                                        <TextAreaInput
                                            id="internal_objectives"
                                            type="text"
                                            class="my-1 block w-full "
                                            required
                                            v-model="form.internal_objectives"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    </div>
                                </div>
                                <div class="m-5">
                                    <p class="font-bold">
                                        Duration <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2" >
                                        <label for="from" class="pr-2">From: </label>
                                        <input type="date" id="from"  name="from" class="shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" style="width: 25rem" v-model="form.internal_from" />
                                        <label for="to" class="pl-12 pr-2">To: </label>
                                        <input type="date" id="to"  name="to" class="shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" style="width: 25rem" v-model="form.internal_to" />
                                    </div>
                                </div>
                                <div class="m-5">
                                    <p class="font-bold">
                                        Deliverables <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in deliverables"
                                        :key="item">
                                        <TextAreaInput
                                            type="text"
                                            class="deliverables my-1 block w-11/12 "
                                            required
                                            v-model="item.deliverables"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                        <button>
                                            <font-awesome-icon
                                                icon="fa-solid fa-circle-plus"
                                                class="bg-green-500 p-1 mr-5 2xl rounded-full"
                                                style="color: #ffffff"
                                                @click="addRow"
                                            />
                                        </button>
                                    </div>
                                </div>
                                <div class="m-5">
                                    <p class="font-bold">
                                        Funding Source
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between">
                                        <select
                                                id="funding_source_ID"
                                                class="w-full bg-gray-200"
                                                v-model="form.funding_source_ID"
                                            >
                                                <option
                                                    v-for="row in funding_source"
                                                    :key="row.id"
                                                    :value="row.funding_source_ID"
                                                >
                                                    {{ row.funding_code }}
                                                </option>
                                            </select>
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2 p-5">
                                <div class="flex flex-row gap-3" v-show="!editMode">
                                    <SecondaryButton @click="closeModal()"
                                        >Cancel</SecondaryButton
                                    >
                                    <PrimaryButton
                                        type="submit"
                                        class="bg-blue-600"
                                        wire:click.prevent="storeAgencyDeliverables(); storeCrossAgency(); storeICTStruct()"
                                        @click="
                                        save(form);
                                        save2(deliverables);
                                        "
                                    >
                                        Saves
                                    </PrimaryButton>
                                </div>
                                <div class="flex flex-row gap-3" v-show="editMode">
                                    <SecondaryButton @click="closeModal()"
                                        >Cancel</SecondaryButton
                                    >
                                    <PrimaryButton
                                        type="submit"
                                        class="bg-blue-600"
                                        wire:click.prevent="storeAgencyDeliverables(); storeCrossAgency(); storeICTStruct()"
                                        @click="
                                            update(form);
                                            update2(deliverables);
                                        "
                                    >
                                        Update
                                    </PrimaryButton>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>     
    </Modal>

    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
        <div
            class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert"
            id="successMessage"
            v-if="$page.props.flash.message && show"
            x-data="{shown: false, timeout: null}"
					x-init="clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000);"
        >   
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ showMessage.message }}
                    </p>
                </div>
            </div>
        </div>
        <div
            class="bg-red-100 border-t-4 border-red-500 rounded-b text-red-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert"
            id="deleteMessage"
            v-if="$page.props.flash.delete && show"
            x-data="{shown: false, timeout: null}"
            x-init="clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000);"
        >
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ showMessage.delete }}
                    </p>
                </div>
            </div>
        </div>
        <div class="flex flex-row justify-between p-5">
                    <PrimaryButton type="submit" style="color: none" @click="openModal(true)">
                        <div class="flex flex-row justify-center items-center gap-2">
                            <font-awesome-icon icon="fa-solid fa-square-plus"/>
                            <span>Add New</span>
                        </div>
                    </PrimaryButton>

                    <div class="relative text-gray-600">
                        <input type="search" name="search" placeholder="Search" class="bg-white h-10 px-5 pr-10 rounded-full text-sm focus:outline-none">
                        <button type="submit" class="absolute right-0 top-0 mt-3 mr-4">
                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="Capa_1" x="0px" y="0px" viewBox="0 0 56.966 56.966" style="enable-background:new 0 0 56.966 56.966;" xml:space="preserve" width="512px" height="512px">
                            <path d="M55.146,51.887L41.588,37.786c3.486-4.144,5.396-9.358,5.396-14.786c0-12.682-10.318-23-23-23s-23,10.318-23,23  s10.318,23,23,23c4.761,0,9.298-1.436,13.177-4.162l13.661,14.208c0.571,0.593,1.339,0.92,2.162,0.92  c0.779,0,1.518-0.297,2.079-0.837C56.255,54.982,56.293,53.08,55.146,51.887z M23.984,6c9.374,0,17,7.626,17,17s-7.626,17-17,17  s-17-7.626-17-17S14.61,6,23.984,6z"/>
                        </svg>
                        </button>
                    </div>
                </div>
    
                <table class="table-auto border m-5 w-11/12 border-collapse">
                    <thead class="border mx-5 text-white bg-blue-900">
                        <tr class="border mx-5 p-3 text-left ">
                        <th class="mx-5 p-3 text-left">Name / Title</th>
                        <th class="mx-5 p-3 text-left">Objectives</th>
                        <th class="mx-5 p-3 text-left">Duration</th>
                        <th class="mx-5 p-3 text-left">Deliverables</th>
              
                        <th class="mx-5 p-3 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200" 
                        v-for="row in mergedTableData"
                        :key="row.internal_ictID">
                        <td class="mx-5 px-5 text-left align-text-top">{{ row.internal_name }}</td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            {{ row.internal_objectives }}
                        </td>
                        <td class="mx-5 p-5 text-left align-text-top">{{ getYear(row.internal_from) }} - {{ getYear(row.internal_to) }}</td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            <ul style="list-style-type: disc; padding-left: 1em;">
                                <li v-for="deliverable in row.deliverables" :key="deliverable.content">
                                {{ deliverable.content }}
                                </li>
                            </ul>
                        </td>
                        <td class="mx-5 px-5 text-left">
                            <div class="flex flex-row justify-between p-5 align-text-top">
                                <button type="button" @click="edit(row)">
                                    <div class="flex flex-row items-center gap-2">
                                        <font-awesome-icon
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"
                                        />
                                    </div>
                                </button>
                                <button type="button" @click="deleteRow(row); deleteRow2(row);">
                                    <div class="flex flex-row items-center gap-2">
                                        <font-awesome-icon
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"
                                        />
                                    </div>
                                </button>
                            </div>
                        </td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-6 flex justify-between p-5">
                    <p class="text-center ml-6">
                        Showing
                        {{
                            Math.min(
                                paginatedData.length,
                                pageSize * (currentPage - 1) + 1
                            )
                        }}
                        to
                        {{ Math.min(pageSize * currentPage, paginatedData.length) }} of
                        {{ paginatedData.length }} entries
                    </p>
                    <nav>
                        <ul class="pagination">
                            <div class="flex justify-end px-6">
                                <li
                                    class="page-item"
                                    :class="{ disabled: currentPage === 1 }"
                                >
                                    <a
                                        class="page-link border border-black p-2 cursor-pointer hover:bg-gray-300"
                                        @click="prevPage"
                                        >Previous</a
                                    >
                                </li>
                                <li
                                    class="page-item"
                                    v-for="pageNumber in totalPages"
                                    :key="pageNumber"
                                    :class="{ active: pageNumber === currentPage }"
                                >
                                    <a
                                        class="page-link bg-blue-600 text-white p-2 border-black border cursor-pointer"
                                        @click="changePage(pageNumber)"
                                        >{{ pageNumber }}</a
                                    >
                                </li>
                                <li
                                    class="page-item"
                                    :class="{ disabled: currentPage === totalPages }"
                                >
                                    <a
                                        class="page-link border border-black p-2 cursor-pointer hover:bg-gray-300"
                                        @click="nextPage"
                                        >Next</a
                                    >
                                </li>
                            </div>
                        </ul>
                    </nav>
                </div>
    </div>
    
</template>
<script>
import { reactive } from "vue";
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import Modal from "../Modal.vue";
import TextInput from "../TextInput.vue";
import axios from "axios";

export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        Modal,

    },
    props: ["data", "errors", "title"],
    beforeMount() {
        this.getFundingSource();
        this.getInternal();
    },
    data() {
        return {
            // For Show Message
            show: false,
            // === END === For Show Message
            isOpen: false,
            editMode: false,
            tabPage: 0,
            deliverables: [],
            funding_source: [],
            internal_ict:[],
            tableData: [],
            form: {
                internal_from: "",
                internal_to: "",
                internal_objectives: "",
                internal_name: "",
                funding_source_ID: "",
            },
            pageSize: 10,
            currentPage: 1,
            addRow: () =>{
                deliverables.push({deliverables:""});
            },
            removeRow1: (index) =>{
                if(deliverables.length > 1){
                    deliverables.splice(index,1)
                }
            },
        }
    },
    // For Show Message
    watch: {
        '$page.props.flash': {
            handler() {
                this.show = true
				// this.success = this.$page.props.flash.success
				// this.error = this.$page.props.flash.error
                if (this.timeOut) {
                    clearTimeout(this.timeOut)
                }
                this.hide()
            },
            deep: true
        },
    },
    // === END === For Show Message
    setup(){
        const deliverables = reactive([
            {deliverables: ""},
        ])
        const addRow = () =>{
            deliverables.push({deliverables:""});
        }
        const removeRow1 = (index) =>{
            if(deliverables.length > 1){
                deliverables.splice(index,1)
            }
        };
        return {
            deliverables,
            addRow,
            removeRow1,
        };
    },
    computed: {
        // For Show Message
        showMessage() {
            return this.$page.props.flash
        },
        // === END === For Show Message
        mergedTableData() {
            const mergedData = [];

            const groupedData = this.tableData.reduce((result, row) => {
            if (!result[row.internal_ictID]) {
                result[row.internal_ictID] = {
                internal_ictID: row.internal_ictID,
                internal_name: row.internal_name,
                internal_objectives: row.internal_objectives,
                internal_from: row.internal_from,
                internal_to: row.internal_to,
                funding_source_ID: row.funding_source_ID,
                deliverables: []
                };
            }
            result[row.internal_ictID].deliverables.push(row.deliverables);
            return result;
            }, {});

            for (const internalICTID in groupedData) {
            const mergedRow = groupedData[internalICTID];
            mergedRow.deliverables = mergedRow.deliverables.map(deliverable => ({
                content: deliverable
            }));
            mergedData.push(mergedRow);
            }

            return mergedData;
        },

        totalPages() {
            
            return Math.ceil(this.mergedTableData.length / this.pageSize);
        },

        
        paginatedData() {
            const startIndex = (this.currentPage - 1) * this.pageSize;
            const endIndex = startIndex + this.pageSize;
            return this.tableData.slice(startIndex, endIndex);
        },
    },

    methods: {
        // For Show Message
        showData() {
            this.show = true;
        },
        hide() {
            this.timeOut = setTimeout(() => {
                this.show = false
            }, 3000)
        },
        // === END === For Show Message
        getYear(date) {
            return date.substring(0, 4);
        },
        getInternal: function () {
            axios
                .get("http://127.0.0.1:8000/get-internal")
                .then((res) => {
                    this.tableData = res.data;
                    console.log(this.tableData);
                    console.log(res.data);
                })
                .catch();
        },
      
        getFundingSource: function () {
            axios
                .get("http://127.0.0.1:8000/get-funding")
                .then((res) => {
                    this.funding_source = res.data;
                    console.log(this.tableData);
                    console.log(res.data);
                })
                .catch();
        },
        
        openModal: function(){
            this.isOpen = true;
        },
        closeModal: function(){
            this.reset();
            this.isOpen = false;
            this.editMode = false;
        },
        reset: function () {
            this.form = {
                internal_from: "",
                internal_to: "",
                internal_objectives: "",
                internal_name: "",
            };

            this.deliverables = reactive([{ deliverables: '' }]);
        },
        save: function (data) {
            this.$inertia.post("store-internal", data, {
                onSuccess: () => {
                    this.reset();
                    this.editMode = false;
                    this.closeModal();
                    this.getInternal();                    
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },
        save2: function(setup){
            setTimeout(() => { 
                let test = { setup };
                this.$inertia.post("store-deliverables", test, {
                    onSuccess: () => {
                        this.reset();
                        this.editMode = false;
                        this.closeModal();
                        this.getInternal();
                    },
                    onError: (err) => {
                        console.log(err);
                    },
                });
            }, 10);
        },
        edit: function (row) {
            this.form['internal_name'] = row.internal_name;
            this.form['internal_objectives'] = row.internal_objectives;
            this.form['internal_from'] = row.internal_from;
            this.form['internal_to'] = row.internal_to;
            this.form['funding_source_ID'] = row.funding_source_ID;
            this.deliverables = reactive(row.deliverables.map(deliverable => ({ deliverables: deliverable.content })));
           // this.deliverables = reactive(row.deliverables.map(deliverable => ({ deliverables: deliverable.content })));

            this.editMode = true;
            this.openModal(true);

        },
        update: function (data) {
            data.updates = true;
            this.$inertia.post("store-internal", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.getInternal();                    
                },
                onError: (err) => {
                    console.log(err);
                },
            });
            console.log(data);
        },
        update2: function(setup){
            setTimeout(() => {
                let test = { setup };
                test.updates = true;
                this.$inertia.post("store-deliverables", test, {
                    onSuccess: () => {
                        this.reset();
                        this.closeModal();
                        this.getInternal();
                    },
                    onError: (err) => {
                        console.log(err);
                    },
                });
                console.log(test);
            }, 10);
        },
        deleteRow: function(data){
            if(!confirm("Are you sure you want to delete it?")) return;
            data.delete = true;
            this.$inertia.post("store-internal", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.editMode = false;
                    this.getInternal();
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },
        deleteRow2: function(setup){
            let test = { internal_ictID: setup.internal_ictID, deliverables: setup.deliverables }
            test.delete = true;
            console.log(test);
        }
    },
};
</script>