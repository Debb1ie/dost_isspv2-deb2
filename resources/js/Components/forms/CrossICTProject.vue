<template>
    <Modal :show="isOpen">

        <div class="">
            <div>
                <div>
                    <p class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between">
                        CROSS-AGENCY ICT PROJECTS 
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
                                            id="cross_name"
                                            type="text"
                                            class="my-1 block w-full "
                                            required
                                            v-model="form.cross_name"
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
                                            id="cross_objectives"
                                            type="text"
                                            class="my-1 block w-full "
                                            required
                                            v-model="form.cross_objectives"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    </div>
                                </div>

                                

                                <div class="m-5">
                                    <p class="font-bold">
                                        Duration <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2" >
                                        <label for="from" class="px-2">From: </label>
                                        <input type="date" id="from"  name="from" class="pr-7 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" style="width: 26rem" 
                                        v-model="form.cross_from" />
                                        <label for="to" class="px-2">To: </label>
                                        <input type="date" id="to"  name="to" class="pr-5 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" style="width: 26rem" 
                                        v-model="form.cross_to" />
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
                                            id="cross_deliverables"
                                            type="text"
                                            class="my-1 block w-11/12 "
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
                                <div class="m-5">
                                    <p class="font-bold">
                                        Lead Agency
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between">
                                        <TextAreaInput
                                            id="cross_lead"
                                            type="text"
                                            class="my-1 block w-full "
                                            required
                                            v-model="form.cross_lead"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    </div>
                                </div>
                                <div class="m-5">
                                    <p class="font-bold">
                                        Implementing Agency
                                        <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between">
                                        <TextAreaInput
                                            id="cross_implementing"
                                            type="text"
                                            class="my-1 block w-full "
                                            required
                                            v-model="form.cross_implementing"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    </div>
                                </div>
                            </div>
                            
                        </form>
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
    
                <table class="table-auto border m-5 border-collapse">
                    <thead class="border mx-5 text-white bg-blue-900">
                        <tr class="border mx-5 p-3 text-left ">
                        <th class="mx-5 p-3 text-left">NAME / TITLE</th>
                        <th class="mx-5 p-3 text-left">OBJECTIVES</th>
                        <th class="mx-5 p-3 text-left">DURATIONS</th>
                        <th class="mx-5 p-3 text-left">DELIVERABLES</th>
                        <th class="mx-5 p-3 text-left">LEAD AGENCY</th>
                        <th class="mx-5 p-3 text-left">IMPLEMENTING AGENCIES</th>
                        <th class="mx-5 p-3 text-left">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                    <tr class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200" v-for="(row, input) in mergedTableData" :key="row.cross_agency_ID">
                        <td class="mx-5 px-5 text-left align-text-top">{{ row.cross_name }}</td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            {{ row.cross_objectives }}
                        </td>
                        <td class="mx-5 p-5 text-left align-text-top">{{ row.cross_from }} - {{ row.cross_to }}</td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            <ul style="list-style-type: disc; padding-left: 1em;">
                                <li v-for="cross_deliverables in row.cross_deliverables" :key="cross_deliverables.content">
                                {{ cross_deliverables.content }}
                                </li>
                            </ul>
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            {{ row.cross_lead }}
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            {{ row.cross_implementing }}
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
                                <button type="button" @click="deleteRow(row)">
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
                    <!-- <tr class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200">
                        <td class="mx-5 px-5 text-left align-text-top">Asset Information Management Program</td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            <p>To establish an integrated tax system designed to provide a standard processing framework for the Bureau's 
                                functions related to tax collection and administration
                            </p>
                        </td>
                        <td class="mx-5 p-5 text-left align-text-top">2022-2024</td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            <li>Integrated Tax System</li>
                            <li>Integrated Tax Database</li>
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            <p>DOF and BIR
                            </p>
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            <p>DOF and TPIs (SEC, LRA, BOC, CAAP, MARINA,LTFRB, LTO, IPO, IC, BOI)
                            </p>
                        </td>
                        
                        <td class="mx-5 px-5 text-left">
                            <div class="flex flex-row justify-between p-5 align-text-top">
                                <button>
                                <div class="flex flex-row items-center gap-2">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center gap-2">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr> -->
                        
                    </tbody>
                </table>

                <div class="m-5 text-gray-700 flex justify-between">
                    <div>
                        Showing 1 to 1 of 1 entries
                    </div>
                    <div>
                    <button class="mx-5 border-2 bg-gray-200">
                        Previous
                    </button>
                    <button class="mx-5 border-2 bg-gray-200">
                        Next
                    </button>
                    </div>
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

export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        Modal,
    },
    props: ["data", "errors", "title"],
    beforeMount() {
        this.getFundingSource();
        this.getCrossAgency();
    },
    mounted() {
    this.getCrossAgency();
  },
    data() {
        return {
            // For Show Message
            show: false,
            editMode: false,
            // === END === For Show Message
            isOpen: false,
            tabPage: 0,
            cross_deliverables: [],
            funding_source: [],
            cross_agency:[],
            tableData:[],
            form: {
                cross_from: "",
                cross_to: "",
                cross_objectives: "",
                cross_name: "",
                cross_lead: "",
                cross_implementing: "",
                funding_source_ID: "",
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
            if (!result[row.cross_agency_ID]) {
                result[row.cross_agency_ID] = {
                cross_agency_ID: row.cross_agency_ID,
                cross_name: row.cross_name,
                cross_objectives: row.cross_objectives,
                cross_from: row.cross_from,
                cross_to: row.cross_to,
                cross_lead: row.cross_lead,
                cross_implementing: row.cross_implementing,
                funding_source_ID: row.funding_source_ID,
                cross_deliverables: []
                };
            }
            result[row.cross_agency_ID].cross_deliverables.push(row.cross_deliverables);
            return result;
            }, {});

            for (const cross_agency_ID in groupedData) {
            const mergedRow = groupedData[cross_agency_ID];
            mergedRow.cross_deliverables = mergedRow.cross_deliverables.map(cross_deliverables => ({
                content: cross_deliverables
            }));
            mergedData.push(mergedRow);
            }

            return mergedData;
        }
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
        getCrossAgency: function () {
            axios
                .get("http://127.0.0.1:8000/get-cross")
                .then((res) => {
                    this.tableData = res.data;
                    console.log(this.tableData);
                    console.log(res.data);
                })
                .catch();
        },
        openModal: function(){
            this.isOpen=true;
        },
        closeModal: function(){
            this.isOpen = false;
            this.editMode = false;
        },
        reset: function () {
            this.form = {
                cross_from: "",
                cross_to: "",
                cross_objectives: "",
                cross_name: "",
                cross_lead: "",
                cross_implementing: "",
                funding_source_ID: "",
            };
        },
        save: function (data) {
            this.$inertia.post("/store-cross-agency", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.getCrossAgency();
                    this.editMode = false;            
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },
        save2: function(setup){
            let test = { setup };
            this.$inertia.post("/store-cross-deliverables", test, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.getCrossAgency();
                    this.editMode = false;
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },
        edit: function (row) {
            this.form['cross_name'] = row.cross_name;
            this.form['cross_lead'] = row.cross_lead;
            this.form['cross_objectives'] = row.cross_objectives;
            this.form['cross_from'] = row.cross_from;
            this.form['cross_to'] = row.cross_to;
            this.form['cross_implementing'] = row.cross_implementing;
            this.form['funding_source_ID'] = row.funding_source_ID;
            this.cross_deliverables = reactive(row.cross_deliverables.map(cross_deliverables => ({ cross_deliverables: cross_deliverables.content })));
           // this.deliverables = reactive(row.deliverables.map(deliverable => ({ deliverables: deliverable.content })));

            this.editMode = true;
            this.openModal(true);
            console.log(row);

        },
        deleteRow: function(data){
            data.delete = true;
            if (!confirm("Are you sure want to remove?")) return;
            this.$inertia.post("store-cross-agency", data, {
                onSuccess: () => {
                    this.reset();
                    this.closeModal();
                    this.getCrossAgency();
                },
                onError: (err) => {
                    console.log(err);
                },
            });
            console.log(data);
        },
    },
};
</script>