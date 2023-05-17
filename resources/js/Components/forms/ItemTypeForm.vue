<template>
    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
        <Modal :show="isOpen">
                <div class="border rounded-lg border-gray-500">
                    <div>
                        <div>
                            <p class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between">
                                Item Type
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
                    </div>

                    <div class="m-5 text-gray-700">
                        <form @submit.prevent="submit">
                            <div class="border-b border-gray-400">
                                <div class="m-5">
                                    <p class="font-bold">
                                        Item Type <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <TextAreaInput
                                            id="legal-basis"
                                            type="text"
                                            class="my-1 block w-full bg-gray-100"
                                            required
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    </div>
                                </div>

                                <div class="m-5">
                                    <p class="font-bold">
                                        Item Type <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <input type="checkbox" name="ICT Project" placeholder="ICT Project" class="bg-white text-sm focus:outline-none">
                                        <span class="ml-3">ICT Project</span>
                                    </div>
                                    <div>
                                        <input type="checkbox" name="ICT Project" placeholder="ICT Project" class="bg-white text-sm focus:outline-none">
                                        <span class="ml-3">Office Productivity</span>
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    </div>
                                </div>

                                <div class="m-5">
                                    <p class="font-bold">
                                        Item Type <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2">
                                        <input type="checkbox" name="ICT Project" placeholder="ICT Project" class="bg-white text-sm focus:outline-none">
                                        <span class="ml-3">Capital Outlay (CO) (>50k)</span>
                                    </div>
                                    <div>
                                        <input type="checkbox" name="ICT Project" placeholder="ICT Project" class="bg-white text-sm focus:outline-none">
                                        <span class="ml-3">Maintenance and Other Operating Expenses (MOOE) (>50k)</span>
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                    </div>
                                </div>

                                </div>
                                <div class="mt-5 flex flex-row justify-end">
                                    <div class="flex flex-row gap-3">
                                        <SecondaryButton @click="closeModal()">Cancel</SecondaryButton>
                                        <PrimaryButton type="submit" class="bg-blue-600">
                                            Save
                                        </PrimaryButton>
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>              
            </Modal>

        <div class="mx-5">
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
            </div> 

            <table class="table-auto border-2 m-5 border-collapse w-11/12"> 
                <thead class="border-2 mx-5 text-white bg-blue-700">
                    <tr class="border-2 mx-5 p-3 text-left text-white">
                        <td class="border-2 mx-5 p-3 text-left text-white"><b>Item Type</b></td>
                        <td class="border-2 mx-5 p-3 text-left text-white"><b>ICT Project / Office Productivity</b></td>
                        <td class="border-2 mx-5 p-3 text-left text-white"><b>CO / MOOE</b></td>
                        <td class="border-2 mx-5 p-3 text-left text-white"><b>Action</b></td>
                    </tr>
                    </thead>
                    <tbody>
                    <tr class="border-2 mx-5 text-left align-text-top odd:white even:bg-gray-100">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            Communication Equipment
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            ICT Project / Office Productivity
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            CO / MOOE
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row justify-center align-text-top mt-2">
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-2 mx-5 text-left align-text-top odd:white even:bg-gray-100">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            ICT Consultancy Services
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            ICT Project
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            MOOE
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row justify-center align-text-top mt-2">
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-2 mx-5 text-left align-text-top odd:white even:bg-gray-100">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            ICT Equipment
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            ICT Project / Office Productivity
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            CO  
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row justify-center align-text-top mt-2">
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-2 mx-5 text-left align-text-top odd:white even:bg-gray-100">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            ICT Equipment (Semi-Expendable)
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            ICT Project / Office Productivity
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            MOOE  
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row justify-center align-text-top mt-2">
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-2 mx-5 text-left align-text-top odd:white even:bg-gray-100">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            ICT Internet Subscription
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            ICT Project / Office Productivity
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            MOOE  
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row justify-center align-text-top mt-2">
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-2 mx-5 text-left align-text-top odd:white even:bg-gray-100">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            ICT Software
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            ICT Project / Office Productivity
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            CO / MOOE  
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row justify-center align-text-top mt-2">
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-2 mx-5 text-left align-text-top odd:white even:bg-gray-100">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            ICT Software Subscription
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            ICT Project / Office Productivity
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            MOOE  
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row justify-center align-text-top mt-2">
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-2 mx-5 text-left align-text-top odd:white even:bg-gray-100">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            ICT Supplies & Materials 
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            ICT Project / Office Productivity
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            MOOE  
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row justify-center align-text-top mt-2">
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-2 mx-5 text-left align-text-top odd:white even:bg-gray-100">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            ICT Training 
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            ICT Project
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            MOOE  
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row justify-center align-text-top mt-2">
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-2 mx-5 text-left align-text-top odd:white even:bg-gray-100">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            Printing Equipment
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            ICT Project / Office Productivity
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            CO / MOOE  
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row justify-center align-text-top mt-2">
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="border-2 mx-5 text-left align-text-top odd:white even:bg-gray-100">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            Professional Services
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            ICT Project
                        </td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top">
                            MOOE  
                        </td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
                            <div class="flex flex-row justify-center align-text-top mt-2">
                                <button>
                                <div class="flex flex-row items-center">
                                        <font-awesome-icon 
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"/>
                                    </div>
                                </button>
                                <button>
                                <div class="flex flex-row items-center">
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
                    Showing 1 to 11 of 3 entries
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
        Modal,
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