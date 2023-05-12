<template>
    <!-- <div class="w-10 bg-blue-600 p-5 sticky top-0">
        <div class="flex flex-row justify-between text-2xl">
            <font-awesome-icon icon="fa-square-plus" style="color: none" />
        </div>
    </div> -->
    <div class="mx-5 pt-5 text-gray-700 bg-white">
    <Modal :show="isOpen">
        <div class="border rounded-lg border-gray-500">
            <div>
            <div class="mb-5">
                <p class="font-bold bg-white border-2 rounded-t-md text-blue-700 px-5 pt-5 pb-3 flex justify-between">
                    Strategic Concerns for ICT Use
                <button
                    @click="closeModal()">
                    <div>
                            <font-awesome-icon 
                                icon="fa-solid fa-circle-xmark"
                                class="text-xl rounded-full"
                                />
                    </div>
                </button>
                </p>
            </div>
            <i>
                <p class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5 flex justify-evenly">
                    Fill-in Instructions:<br>
                    - List each MFO which can be enhanced or facilitated by the adoption of ICT in case the MFO approved by DBM is too broad,
                    please cite the specific product or service under each MFO that can be enhanced or facilitated through ICT. <br>
                    - Describe the actual business operations/activities performed by the organization in relation to Item #1.<br>
                    - Refer to the barriers/obstacles that hinder or cause delay in the performance of the business operations/activities identified in Item #2.<br>
                    - Indicate the intended ICT solution to address the problems cited in Item #3.
                </p>
            </i>

        </div>
        <div class="m-5 text-gray-700">
            <form @submit.prevent="submit">
            <div class="border-b border-gray-400">
            <div class="m-5">
                <p class="font-bold">
                    Major Final Output <span class="text-red-700">*</span>
                </p>
                <div class="mt-2">
                    <TextAreaInput
                        id="majorFinalOutput"
                        type="text"
                        class="my-1 block w-11/12 bg-gray-100"
                        v-model="major"
                        required
                        
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
            </div>

            <div class="m-5">
                <p class="font-bold">
                    Critical Management / Operating / Business Systems
                    <span class="text-red-700">*</span>
                </p>
                <div v-for="item,index in critical" :key="item" class="mt-2 flex justify-between">
                    <input type="hidden" id="stratType" class="form-control" :value="critical">
                    <TextAreaInput
                        id="critical"
                        type="text"
                        class="my-1 block w-full pr-5 bg-gray-100"
                        required
                        v-model="item.critical"
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                    <button>
                        <font-awesome-icon 
                            icon="fa-solid fa-circle-plus"
                            class="bg-green-500 p-1 ml-5 rounded-full"
                            style="color:#ffffff"
                            @click="addRow"
                        />
                    </button>
                    <button>
                        <font-awesome-icon 
                            icon="fa-solid fa-circle-minus"
                            class="bg-red-500 p-1 ml-1 rounded-full"
                            style="color:#ffffff"
                            @click="removeRow1(index)"
                        />
                    </button>
                </div>
            </div>

            <div class="m-5">
                <p class="font-bold">
                    Problems <span class="text-red-700">*</span>
                </p>       
                <div v-for="item,index in problem" :key="item " class="mt-2 flex justify-between">
                    <input type="hidden" id="stratType" class="form-control" :value="problem">
                    <TextAreaInput
                        id="problem"
                        type="text"
                        class="my-1 block w-full bg-gray-100"
                        required
                        v-model="item.problem"
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                    <button>
                        <font-awesome-icon 
                            icon="fa-solid fa-circle-plus"
                            class="bg-green-500 p-1 ml-5 rounded-full"
                            style="color:#ffffff"
                            @click="addRow2"
                        />
                    </button>
                    <button>
                        <font-awesome-icon 
                            icon="fa-solid fa-circle-minus"
                            class="bg-red-500 p-1 ml-1 rounded-full"
                            style="color:#ffffff"
                            @click="removeRow2(index)"
                        />
                    </button>
                </div>
            </div>

            <div class="m-5">
                <p class="font-bold">
                    Intended Use of ICT <span class="text-red-700">*</span>
                </p>
                <div v-for="item,index in intended" :key="item " class="mt-2 flex justify-between">
                    <input type="hidden" id="stratType" class="form-control" :value="intended">
                    <TextAreaInput
                        id="intended"
                        type="text"
                        class="my-1 block w-full bg-gray-100"
                        required
                        v-model="item.intended"
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                    <button>
                        <font-awesome-icon 
                            icon="fa-solid fa-circle-plus"
                            class="bg-green-500 p-1 ml-5 rounded-full"
                            style="color:#ffffff"
                            @click="addRow3"
                        />
                    </button>
                    <button>
                        <font-awesome-icon 
                            icon="fa-solid fa-circle-minus"
                            class="bg-red-500 p-1 ml-1 rounded-full"
                            style="color:#ffffff"
                            @click="removeRow3(index)"
                        />
                    </button>
                </div>
            </div>
            </div>
            <div class="mt-5 flex flex-row justify-end">
                <div class="flex flex-row gap-3">
                    <SecondaryButton @click="closeModal()">Cancel</SecondaryButton>
                    <PrimaryButton type="submit" class="bg-blue-600"
                        wire:click.prevent="storeMajorInput(); storeCriticalManagement(); storeProblem();storeIntended()"
                        @click="save(major,critical,problem,intended);">
                        Save
                    </PrimaryButton>
                </div>
            </div>
        </form>
        </div>
    </div>
    </Modal>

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
    
    <table class="table-auto border-2 m-5 border-collapse">
        <thead class="border-2 mx-5">
            <tr class="border-2 mx-5 p-3 text-left text-blue-700">
            <th class="border-2 mx-5 p-3 text-left text-blue-700">Major Final Output</th>
            <th class="border-2 mx-5 p-3 text-left text-blue-700">Critical Management / Operating / Business Systems</th>
            <th class="border-2 mx-5 p-3 text-left text-blue-700">Problems</th>
            <th class="border-2 mx-5 p-3 text-left text-blue-700">Intended Use of ICT</th>
            <th class="border-2 mx-5 p-3 text-left text-blue-700">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-2 mx-5 text-left align-text-top">
            <td class="border-2 mx-5 px-5 text-left align-text-top">Assessment Service</td>
            <td class="border-2 mx-5 px-5 text-left align-text-top">Tax Audit</td>
            <td class="border-2 mx-5 p-5 text-left align-text-top"><li>Difficulty in objective audit selection due to lack of tax and information returns data within ITS 
                (arising from limited data encoding, backlog in encoding, lack of data processors in the RDOs)</li>
            <li> Difficulty in monitoring the level of taxpayer compliance</li></td>
            <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top"><li>Case Management System</li>
                <li>OCR</li>
                <li>Business Intelligence</li>
                <li>eReport Card - Provides taxpayers with information on their company's tax payment performance</li>
                <li>eRaffle (Premyo sa Resibo)</li>
                <li>Computer-Assisted Audit Tools & Techniques System (CAATTS)</li>
                <li>Geographic Information System (GIS)</li>
            </td>
            <td class="border-2 mx-5 px-5 text-left">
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
            <tr class="border-2 mx-5 px-5 text-left align-text-top">
            <td class="border-2 mx-5 px-5 text-left align-text-top">Collection Service</td>
            <td class="border-2 mx-5 px-5 text-left align-text-top">Returns Processing</td>
            <td class="border-2 mx-5 px-5 text-left align-text-top"><li>Difficulty in filing tax declarations</li></td>
            <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top"><li>eFPS - An online facility to receive electronic tax returns and payments</li></td>
            <td class="border-2 mx-5 px-5 text-left align-text-top">
                <div class="flex flex-row justify-between p-5 align-text-top text-left">
                    <button>
                    <div class="flex flex-row justify-center items-center gap-2">
                            <font-awesome-icon 
                                icon="fa-solid fa-pen"
                                class="bg-blue-500 p-1 m-2 rounded-full"
                                style="color: #ffffff"/>
                        </div>
                    </button>
                    <button>
                    <div class="flex flex-row justify-center items-center gap-2">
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

    <div class="m-5 pb-5 text-gray-700 flex justify-between">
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
import axios from "axios";

export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        Modal,
    },
    props: ["data", "errors", "title"],
    data() {
        return{
            isOpen:false,
            major: null,
        }
    },

    setup(){
        const critical = reactive([
            {critical: ""},
        ])
        const problem = reactive([
            { problem:" "},
        ])
        const intended = reactive([
            { intended:" "},
        ])
        const addRow = () =>{
            critical.push({critical:""});
        }
        const addRow2 = () =>{
            problem.push({problem:""});
        }
        
        const addRow3 = () =>{
            intended.push({intended:""});
        }
        const removeRow1 = (index) =>{
            if(critical.length > 1){
                critical.splice(index,1)
            }
        }
        const removeRow2 = (index) =>{
            if(problem.length > 1){
                problem.splice(index,1)
            }
            
        }
        const removeRow3 = (index) =>{
            if(intended.length > 1){
                intended.splice(index,1)
            }
            
        }
        return{
            critical,
            problem,
            intended,
            addRow,
            addRow2,
            addRow3,
            removeRow1,
            removeRow2,
            removeRow3,
        }
    },



    methods: {
        openModal: function(value){
            this.isOpen=value;
        },
        closeModal: function(){
            this.isOpen = false;
        },

        reset: function () {
            this.major = {
                major: null,
            };
            this.critical={
                critical: null,
            };
            this.problem ={
                problem: null,
            }
            this.intended = {
                intended: null,
            }
        },
        save: function (major,critical,problem,intended) {

            axios.post('http://127.0.0.1:8000/store-major',{
                    major,
                    critical,
                    problem,
                    intended,
            }).then((res)=>{
                console.log(res);
            }).catch((err) => {
                console.log(err);
            })
        },
    },
};
</script>
