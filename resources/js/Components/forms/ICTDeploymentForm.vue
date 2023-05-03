<template>
    <Modal :show="isOpen">
        <div class="border rounded-lg border-gray-500">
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
                <div>
                    <p class="p-5">
                        Type of ICT Project
                        <span class="text-red-700">*</span>
                        <span class="pl-14">
                            <Checkbox
                                type="checkbox"
                                id="InternalICTProject"
                                value="InternalICTProject"
                                v-model="checkedValue"
                                @click="checkedValue()"
                            />
                            <label for="InternalICTProject" class="pl-0 m-1">
                                Internal ICT Project
                            </label>
                            
                        </span>
                        <span class="pl-5">
                            <Checkbox
                                type="checkbox"
                                id="Cross-Agency ICT Project"
                                value="Cross-Agency ICT Project"
                                v-model="checkedValue"
                                @click="checkedValue()"
                            />
                            <label for="InternalICTProject" class="pl-0 m-1">
                                Cross-Agency ICT Project
                            </label>
                                
                          
                        </span>
                    </p>
                </div>
                <i>
                    <p class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5 flex justify-evenly">
                        Fill-in Instructions:<br>
                        - Write the name/title of the ICT project to be described.<br>
                        - List specific objectives.<br>
                        - Indication duration of project. <br>
                        - List deliverables (e.g. for issuance, trainings to be conducted, covered ISs and DBs identified in IS strategy, infrastructure, etc.)
                    </p>
                </i>
            </div>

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
                        <i><a href = "http://127.0.0.1:8000/part-three">continuation...
                            <font-awesome-icon 
                                icon="fa-solid fa-arrow-right-long"
                                class="pl-2"
                                style="color:#cd7018"/>
                        </a></i>
                    </div>
                </form>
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
    
                <table class="table-auto border-2 m-5 border-collapse">
                    <thead class="border-2 mx-5 text-white bg-blue-700">
                        <tr class="border-2 mx-5 p-3 text-left ">
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Name / Title</th>
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Objectives</th>
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Duration</th>
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Deliverables</th>
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Agency(ies)</th>
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Total Cost</th>
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-2 mx-5 text-left align-text-top">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">Tax Computerization Project</td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            <p>To establish an integrated tax system designed to provide a standard processing framework for the Bureau's 
                                functions related to tax collection and administration
                            </p>
                        </td>
                        <td class="border-2 mx-5 p-5 text-left align-text-top">2022-2024</td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            <li>Integrated Tax System</li>
                            <li>Integrated Tax Database</li>
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            &nbsp;
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            942,500.75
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
                        <td class="border-2 mx-5 px-5 text-left align-text-top">Asset Information Management Program</td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            To establish a systematic, strategic and integrated revenue management system for assets-related transactions 
                            for enhanced fiscal policy formulation and improved revenue collection.
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">2022-2023</td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            <li>
                                Build-up of a taxpayer database management system of asset-related and other relevant 
                                information from processed tax amnesty returns, SALNs, TPI, and other existing internal information
                            </li>
                            <li>
                                Development of business intelligence solutions for administration and decision-making process
                            </li>
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top"> 
                            <li>DOF</li>
                            <li>DBM</li>
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            1,028,317.00
                        </td>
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
        Modal
    },
    props: ["data", "errors", "title"],
    data() {
        return {
            isOpen:false
        }
    },
    methods: {
        openModal: function(value){
            this.isOpen=value;
        },
        closeModal: function(){
            this.isOpen = false;
        }
    },
};
</script>