<template>
    <SystemLayout title="ICT Projects" label="ICT Projects">
        <div class=" bg-white">
            <div class="bg-gray-100">
                <div class=" flex justify-between">
                    <div class="mx-10 pt-5">
                        <p><b>ICT Projects</b></p>
                    </div>
                    <div class="mx-10">
                        <SystemBreadCrumbs :navitem="navList"/>
                    </div>     
                </div>
                <div class="border-b-2 border-solid mx-5 mt-3">
                    <div
                        class="text-sm font-medium text-center text-black-500"
                    >
                        <ul class="flex flex-wrap -mb-px">
                            <li class="mr-0.5 rounded-t-lg bg-gray-200">
                                <p
                                    :class="activeClassTab(0)"
                                    @click="setPageOnClick(0)"
                                >   <font-awesome-icon
                                                icon="fa-solid fa-gears"
                                                class="text-xl"
                                    />
                                    ICT Project
                                </p>
                            </li>
                            <li class="mr-0.5 rounded-t-lg bg-gray-200">
                                <p
                                    :class="activeClassTab(1)"
                                    @click="setPageOnClick(1)"
                                >   <font-awesome-icon
                                                icon="fa-solid fa-gears"
                                                class="text-xl"
                                    />
                                    ICT Organizational Structure
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>
                </div>    
                <!-- <div class="flex flex-row justify-between p-5">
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
                </div> -->
    
                <!-- <table class="table-auto border-2 m-5 border-collapse">
                    <thead class="border-2 mx-5 text-white bg-blue-700">
                        <tr class="border-2 mx-5 p-3 text-left ">
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Name / Title</th>
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Objectives</th>
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Duration</th>
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Deliverables</th>
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Agency(ies)</th>
                        <th class="border-2 mx-5 p-3 text-left border-gray-400">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-2 mx-5 text-left align-text-top">
                        <td class="border-2 mx-5 px-5 text-left align-text-top">Tax Computerization Project</td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top">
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
                        <td class="border-2 mx-5 px-5 text-left align-text-top">2022-2024</td>
                        <td class="border-2 mx-5 px-5 pb-5 text-left align-text-top"><li>eFPS - An online facility to receive electronic tax returns and payments</li></td>
                        <td class="border-2 mx-5 px-5 text-left align-text-top"> 
                            <li>DOF</li>
                            <li>DBM</li>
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
                </div> -->
         
        </div>
        <div v-if="tabPage === 0">
                <IctProjectForm />
        </div>
        <div v-if="tabPage === 1">
                <IctOrgStructure />
        </div>
    </SystemLayout>
</template>

<script>
import SystemLayout from "../Layouts/SystemLayout.vue";
import SystemBreadCrumbs from "../Components/common/SystemBreadCrumbs.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import PrimaryButton from "../Components/PrimaryButton.vue";
import SecondaryButton from "../Components/SecondaryButton.vue";
import TextAreaInput from "../Components/TextAreaInput.vue";
import IctOrgStructure from "../Components/forms/IctOrgStructure.vue";
import IctProjectForm from "../Components/forms/IctProjectForm.vue";
export default {
    components: {
        SystemLayout,
        SystemLayout,
        SystemBreadCrumbs,
        InputError,
        InputLabel,
        TextInput,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        IctOrgStructure,
        IctProjectForm,
    },
    props: ["data", "errors"],
    data() {
        return {
            navList: [
                {
                    label: "Home",
                    link: "/dashboard",
                },
                {
                    label: "ICT Projects",
                    link: "|",
                },
            ],
            tabPage: 0, // 0 - Vision/Mission Statement / 1 - Agency Profile/ 2 - Agency Environment/ 3 - Present ICT Situation/ 4 - Strategic Concerns
        };
    },
    // created: function () {
    //     console.log(this.user);
    // },
    methods: {
        activeClassTab(page) {
            if (page === this.tabPage) {
                return "inline-block p-4 text-blue-800 bg-white rounded-t-lg active cursor-pointer";
            }
            return "inline-block p-4 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300 cursor-pointer";
        },
        setPageOnClick: function (page = 0) {
            this.tabPage = page;
        },
    },
};
</script>