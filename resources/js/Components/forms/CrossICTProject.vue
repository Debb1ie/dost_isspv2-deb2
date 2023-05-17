<template>
    <Modal :show="isOpen">
        <div>
            <div>
                    <p class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between">
                        ICT Project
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
                </div>
                <div class="m-5">
                        <p class="font-bold">
                            Lead Agency(ies) <span class="text-red-700">*</span>
                        </p>
                        <div class="mt-2 flex justify-between">
                            <select class="w-11/12 bg-gray-200" id="leadAgency">
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                            </select>
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                            <button>
                                <font-awesome-icon 
                                    icon="fa-solid fa-circle-plus"
                                    class="bg-green-500 p-1 ml-6 rounded-full"
                                    style="color:#ffffff"
                                />
                            </button>
                        </div>
                </div>
                <div class="m-5">
                        <p class="font-bold">
                            Implementing Agency(ies) <span class="text-red-700">*</span>
                        </p>
                        <div class="mt-2 flex justify-between">
                            <select class="w-11/12 bg-gray-200" id="leadAgency">
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                            </select>
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                            <button>
                                <font-awesome-icon 
                                    icon="fa-solid fa-circle-plus"
                                    class="bg-green-500 p-1 ml-6 rounded-full"
                                    style="color:#ffffff"
                                />
                            </button>
                        </div>
                </div>
                <div>
                    <p class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 mb-5 flex justify-between">
                        Performance Measurement
                    </p>
                </div>
                <i>
                 <p class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5 flex justify-evenly">
                         Fill-in Instructions:<br>
                         Considering all the ICT Projects, complete the information required below on the outcome or result that the agency wants to attain.<br>
                         - Write the hierarchy of outcomes of the ICT Project clustered required below based on the outcome or result that the agency wants to attain. <br>
                         - List measurable indicators that will prove that the outcomes and outputs mentioned in column 1 have been achieved. <br>
                         - Enumerate targets of the project for each OVI in column 2 prior to the implementation of the ICT project.<br>
                         - Identify data collection method for gathering the required data. <br>
                         - Identify the Unit, internal or external to the agenchy, responsible for collecting the data. Information will have to be analyzed and submitted by M&E Teams to ICTO.

                 </p>
                </i>
                <div class="flex row-span-1 border-b  border-gray-400">
                    <table class="table-auto border-2 m-3 border-collapse">
                        <thead class="border-2 mx-5 text-white bg-blue-500">
                                <tr class="border-2 mx-5 p-3 text-left ">
                                <th class="border-2 mx-5 p-3 text-left border-gray-400">Hierarchy of Targeted Results</th>
                                <th class="border-2 mx-5 p-3 text-left border-gray-400">Objectives Verifiable Indicators</th>
                                <th class="border-2 mx-5 p-3 text-left border-gray-400">Baseline Data</th>
                                <th class="border-2 mx-5 p-3 text-left border-gray-400">Target</th>
                                <th class="border-2 mx-5 p-3 text-left border-gray-400">Data Collection Method</th>
                                <th class="border-2 mx-5 p-3 text-left border-gray-400">Responsibility to collect data</th>
                            </tr>
                        </thead>
                        <tbody v-for="item,index in form" :key="item">
                            <tr class="pt-5 border-t border-gray-400">  
                                <td class="text-center">
                                    <input type="text" class="border-transparent rounded text-center w-11/12 bg-gray-100" 
                                        id="hierarchy" v-model="item.hierarchy" >
                                </td>
                                <td class="text-center">
                                    <input type="text" class="border-transparent rounded text-center w-11/12 bg-gray-100" 
                                        id="objectives" v-model="item.objectives" >
                                </td>
                                <td class="text-center">
                                    <input type="text" class="border-transparent rounded text-center w-11/12 bg-gray-100" 
                                        id="baseline" v-model="item.baseline" >
                                </td>
                                <td class="text-center">
                                    <input type="text" class="border-transparent rounded text-center w-11/12 bg-gray-100" 
                                        id="target" v-model="item.target" >
                                </td>
                                <td class="text-center">
                                    <input type="text" class="border-transparent rounded text-center w-11/12 bg-gray-100" 
                                        id="dataCollection" v-model="item.dataCollection" >
                                </td>
                                <td class="text-center">
                                    <input type="text" class="border-transparent rounded text-center w-11/12 bg-gray-100" 
                                        id="responsibility" v-model="item.responsibility" >
                                </td>
                                
                            </tr>     
                        </tbody>
                    </table>
                    <div class="mt-32 flex row m-1">
                        <button>
                            <font-awesome-icon 
                                icon="fa-solid fa-circle-plus"
                                class="bg-green-500 p-1 rounded-full"
                                @click="addRow"
                                style="color:#ffffff"
                            />
                        </button>
                        <button class="pl-1">
                            <font-awesome-icon 
                                icon="fa-solid fa-circle-minus"
                                class="bg-red-500 p-1 rounded-full"
                                style="color:#ffffff"
                                @click="removeRow(index)"
                            />
                        </button>
                    </div>
                </div>
                <div class="flex justify-end pr-7 pt-5 pb-5 text-orange-500">
                        <i @click="openModal2(true)">continuation....
                            <font-awesome-icon 
                                icon="fa-solid fa-arrow-right-long"
                                class="pl-2"
                                style="color:#cd7018"/>
                        </i>
                </div>      
        </div>
    </Modal>
    <div>
        <p class=" text-black px-5 pt-3 pb-3 flex">
                        Implementation Schedule
                        <span class="text-red-700">*</span>
            <div class="pl-20 flex justify-between">
                <span class="px-5">
                            <input
                                type="checkbox"
                                value="2024"
                                v-model="checkedValue"
                            />
                            <label for="2024" class="pl-0 m-1">
                                2024
                            </label>         
                        </span>
                        <span class="pl-5 px-5">
                            <input
                                type="checkbox"
                                value="2025"
                                v-model="checkedValue"
                            />
                            <label for="2025" class="pl-0 m-1">
                                2025
                            </label>         
                        </span>
                        <span class="pl-5 px-5">
                            <input
                                type="checkbox"
                                value="2026"
                                v-model="checkedValue"
                            />
                            <label for="2026" class="pl-0 m-1">
                                2026
                            </label>         
                        </span>
            </div>
                        
        </p>
    </div>
    <i>
                 <p class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5 flex justify-evenly">
                        Fill-in Instructions:<br>
                        - Write the name/title of the ICT project to be described. <br>
                        - List specific objectives.
                        - Indicate duration of project.
                        - List deliverables (e.g. policies for issuance, training to be conducted, covered ISs and Dbs identified in IS Strategy, infrastructure, etc.) <br>
                        - Identify the lead agency.<br>
                        - Identify the implementing agencies.<br>
                 </p>       
     </i>
     <div class="m-5 text-gray-700">
            <form @submit.prevent="submit">
                <div class="border-b border-gray-400">
                    <div class="m-5">
                        <p class="font-bold">
                            Name/Title <span class="text-red-700">*</span>
                        </p>
                        <div class="mt-2">
                            <TextAreaInput
                                id="legal-basis"
                                type="text"
                                class="my-1 block w-11/12 bg-gray-100"
                                required
                            />
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        </div>
                    </div>

                    <div class="m-5">
                        <p class="font-bold">
                            Funding Source
                            <span class="text-red-700">*</span>
                        </p>
                        <div class="mt-2 flex justify-between">
                            <select class="w-11/12 bg-gray-200" id="fundingSource">
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                                <option value=""></option>
                            </select>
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
                                id="legal-basis"
                                type="text"
                                class="my-1 block w-11/12 bg-gray-100"
                                required
                            />
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        </div>
                    </div>
                    <div class="m-5">
                        <p class="font-bold">
                            Deliverables <span class="text-red-700">*</span>
                        </p>
                        <div class="mt-2 flex justify-between">
                            <TextAreaInput
                                id="legal-basis"
                                type="text"
                                class="my-1 block w-full bg-gray-100"
                                required
                            />
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                            <button>
                                <font-awesome-icon 
                                    icon="fa-solid fa-circle-plus"
                                    class="bg-green-500 p-1 ml-6 rounded-full"
                                    style="color:#ffffff"
                                />
                            </button>
                        </div>
                    </div>

                    <div class="m-5">
                        <p class="font-bold">
                            Duration <span class="text-red-700">*</span>
                        </p>
                        <div class="mt-2">
                            <label for="from" class="pr-2">From: </label>
                            <input type="date" id="from" name="from" class="pr-7">
                            <label for="to" class="pl-24 pr-2">To: </label>
                            <input type="date" id="to" name="to" class="pr-5">
                        </div>
                    </div>
                </div>
                <div class="flex justify-end pr-7 pt-5 text-orange-500">
                    <i @click="openModal(true)">continuation...
                        <font-awesome-icon 
                            icon="fa-solid fa-arrow-right-long"
                            class="pl-2"
                            style="color:#cd7018"/>
                    </i>
                </div>
            </form>
     </div>
 
 </template>
 <script>
  import { reactive } from "vue";
 import InputLabel from "../InputLabel.vue";
 import PrimaryButton from "../PrimaryButton.vue";
 import SecondaryButton from "../SecondaryButton.vue";
 import TextAreaInput from "../TextAreaInput.vue";
 import Checkbox from "../Checkbox.vue";
 import Modal from "../Modal.vue";
 export default {
     components: {
         InputLabel,
         PrimaryButton,
         SecondaryButton,
         TextAreaInput,
         Modal,
         Checkbox
     },
     props: ["data", "errors", "title"],
     data() {
         return {
             isOpen:false
         }
     },
     setup(){
        const form = reactive([
            {hierarchy:'',objectives:'',baseline:'',target:'',dataCollection:'',responsibility:''}
        ])
        const addRow = () =>{
            form.push({hierarchy:'',objectives:'',baseline:'',target:'',dataCollection:'',responsibility:''})
        }
        const removeRow = (index) =>{
            if(form.length > 1){
                form.splice(index,1)
            }
            
        }
        return{
            form,
            addRow,
            removeRow,
        }
    },
     methods: {
         openModal: function(value){
             this.isOpen=value;
         },
         closeModal: function(){
             this.isOpen = false;
         },
     },
 };
 </script>