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
                                        Hierarchy of Targeted Results <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in hierarchy"
                                        :key="item">
                                        <TextAreaInput
                                            id="legal-basis"
                                            type="text"
                                            class="my-1 block w-11/12 "
                                            required
                                            v-model="item.hierarchy"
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
                                        Objectively Verifiable Indicators (OVI) <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in ovi"
                                        :key="item">
                                        <TextAreaInput
                                            id="legal-basis"
                                            type="text"
                                            class="my-1 block w-11/12 "
                                            required
                                            v-model="item.ovi"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                        <button>
                                            <font-awesome-icon
                                                icon="fa-solid fa-circle-plus"
                                                class="bg-green-500 p-1 mr-5 2xl rounded-full"
                                                style="color: #ffffff"
                                                @click="addRow1"
                                            />
                                        </button>
                                    </div>
                                </div>
                                <div class="m-5">
                                    <p class="font-bold">
                                        Baseline Data <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in baseline"
                                        :key="item">
                                        <TextAreaInput
                                            id="legal-basis"
                                            type="text"
                                            class="my-1 block w-11/12 "
                                            required
                                            v-model="item.baseline"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                        <button>
                                            <font-awesome-icon
                                                icon="fa-solid fa-circle-plus"
                                                class="bg-green-500 p-1 mr-5 2xl rounded-full"
                                                style="color: #ffffff"
                                                @click="addRow2"
                                            />
                                        </button>
                                    </div>
                                </div> <div class="m-5">
                                    <p class="font-bold">
                                        Targets <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in targets"
                                        :key="item">
                                        <TextAreaInput
                                            id="legal-basis"
                                            type="text"
                                            class="my-1 block w-11/12 "
                                            required
                                            v-model="item.targets"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                        <button>
                                            <font-awesome-icon
                                                icon="fa-solid fa-circle-plus"
                                                class="bg-green-500 p-1 mr-5 2xl rounded-full"
                                                style="color: #ffffff"
                                                @click="addRow3"
                                            />
                                        </button>
                                    </div>
                                </div> <div class="m-5">
                                    <p class="font-bold">
                                        Data Collection Method <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in collection"
                                        :key="item">
                                        <TextAreaInput
                                            id="legal-basis"
                                            type="text"
                                            class="my-1 block w-11/12 "
                                            required
                                            v-model="item.collection"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                        <button>
                                            <font-awesome-icon
                                                icon="fa-solid fa-circle-plus"
                                                class="bg-green-500 p-1 mr-5 2xl rounded-full"
                                                style="color: #ffffff"
                                                @click="addRow4"
                                            />
                                        </button>
                                    </div>
                                </div> <div class="m-5">
                                    <p class="font-bold">
                                        Responsibility to Collect Data <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in responsibility"
                                        :key="item">
                                        <TextAreaInput
                                            id="legal-basis"
                                            type="text"
                                            class="my-1 block w-11/12 "
                                            required
                                            v-model="item.responsibility"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                        <button>
                                            <font-awesome-icon
                                                icon="fa-solid fa-circle-plus"
                                                class="bg-green-500 p-1 mr-5 2xl rounded-full"
                                                style="color: #ffffff"
                                                @click="addRow5"
                                            />
                                        </button>
                                    </div>
                                </div>       
                            </div>
                            
                        </form>
                    </div>
                </div>
            <div class="flex justify-end gap-2 p-5">
                <SecondaryButton
                    @click="
                        closeModal();
                    "
                    >Cancel</SecondaryButton
                >
                <button
                    type="submit"
                    class="inline-flex items-center px-10 py-3 ml-5 mr-10 bg-blue-900 border border-transparent rounded-md font-semibold text-sm text-white capitalize tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    wire:click.prevent="storeOrgStruct(); storeISPlanner()"
                    @click="
                        save(form);
                    "
                >
                    Save
                </button>
            </div>
        </div>
        </div>     
    </Modal>

    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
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
                        <th class="mx-5 p-3 text-left">HIERARCHY OF TARGETED RESULTS</th>
                        <th class="mx-5 p-3 text-left">OBJECTIVELY VERIFIABLE INDICATORS (OVI)</th>
                        <th class="mx-5 p-3 text-left">BASELINE DATA</th>
                        <th class="mx-5 p-3 text-left">TARGETS</th>
                        <th class="mx-5 p-3 text-left">DATA COLLECTION METHODS</th>
                        <th class="mx-5 p-3 text-left">RESPONSIBILITY TO COLLECT DATA</th>
                        <th class="mx-5 p-3 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <tr class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200">
                        <td class="mx-5 px-5 text-left align-text-top">Intermediate outcome of ICT project refers to changes in behavior of targeted stakeholders as a results of the implementation of ICT project. Example: Enhanced access to collection services</td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            <p>% of delinquent taxpayers % taxpayers filing online
                            </p>
                        </td>
                        <td class="mx-5 p-5 text-left align-text-top">Current % of delinquent taxpayers Current % of filing online to total taxpayers</td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            % decrease in delinquent taxpayers  % increase on taxpayers filing online 
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            <p>Mandatory reporting, Business Intelligence module
                            </p>
                        </td>
                        <td class="mx-5 px-5 pb-5 text-left align-text-top">
                            <p>ISG, Project M&E Group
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
                        </tr>
                        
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
    },
    data() {
        return {
            isOpen: false,
            tabPage: 0,
            funding_source: [],
        }
    },
    setup(){
        const hierarchy = reactive([{hierarchy: ""},])
        const addRow = () =>{hierarchy.push({hierarchy:""});}
        const removeRow = (index) =>{if(hierarchy.length > 1){hierarchy.splice(index,1)}};
        const ovi = reactive([{ovi: ""},])
        const addRow1 = () =>{ovi.push({ovi:""});}
        const removeRow1 = (index) =>{if(ovi.length > 1){ovi.splice(index,1)}};

        const baseline = reactive([{baseline: ""},])
        const addRow2 = () =>{baseline.push({baseline:""});}
        const removeRow2 = (index) =>{if(baseline.length > 1){baseline.splice(index,1)}};

        const targets = reactive([{targets: ""},])
        const addRow3 = () =>{targets.push({targets:""});}
        const removeRow3 = (index) =>{if(targets.length > 1){targets.splice(index,1)}};

        const collection = reactive([{collection: ""},])
        const addRow4 = () =>{collection.push({collection:""});}
        const removeRow4 = (index) =>{if(collection.length > 1){collection.splice(index,1)}};

        const responsibility = reactive([{responsibility: ""},])
        const addRow5 = () =>{responsibility.push({responsibility:""});}
        const removeRow5 = (index) =>{if(responsibility.length > 1){responsibility.splice(index,1)}};
        return {
            hierarchy,
            ovi,
            baseline,
            targets,
            collection,
            responsibility,
            addRow,
            addRow1,
            addRow2,
            addRow3,
            addRow4,
            addRow5,
            removeRow,
            removeRow1,
            removeRow2,
            removeRow3,
            removeRow4,
            removeRow5,
        };
    },
    methods: {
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
            this.isOpen=true;
        },
        closeModal: function(){
            this.isOpen = false;
        },
    },
};
</script>