<template>
    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
        <form @submit.prevent="submit">
            <div class="mt-7 mx-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">Conceptual Framework</p>
                <div class="border-b-2 border-x-2 border-dotted bg-gray-400">
                    <p class="text-justify bg-gray-200 border-gray-300 text-sm px-3.5 py-3.5">
                        Fill in Instructions: <br>
                        A. Present the general design of all ISs showing subsystems, linkages, source of data or information and databases. Refer to Annex A-2 for
                           an example of Conceptual Framework of IS. Use red symbols for ISs that are for development, blue symbols for ISs that are for 
                           enchancement, black symbols for ISs that are operational and continuing and green symbols for ISs/applications that will be availed from  
                           iGovPhil Program and other cross-agency ICT projects. (Please see Annex A-3 for the Catalogue of Shared Services that will be provided
                           by iGovPhil and other cross-agency ICT projects.)
                    </p>
                </div>
                <div class="border-b-2 border-x-2 pb-5 pt-5">
                    <div class="mt-2 mx-5">
                        <span class="flex flex-row gap-2">
                            <InputLabel for="conceptual-framework-IS" value="Conceptual Framework for IS (Diagram of is interface)" />
                            <span class="text-red-700">*</span>
                        </span>
                        <input type="file" class="mt-1 block w-full bg-gray-100 file:text-sm file:bg-blue-900 file:text-white hover:file:bg-blue-600 file:py-1.5 file:px-3.5">
                    </div>
                </div>
            </div>

            <!-- <div class="mt-7 mx-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">Detailed Description of Proposed Information</p>
                <div class="border-b-2 border-x-2 border-dotted bg-gray-400">
                    <p class="text-justify bg-gray-200 border-gray-300 text-sm px-3.5 py-3.5">
                        Fill in Instructions: <br>
                        B. Prepare this table as many there are ISs, including its sub-system (SSs). Please rank in order of priority with 1 being the highest.<br>
                        1 - List all ISs proposed for developement or for enchancement as shown in Part II.A page 7.<br>
                        2 - Describe each IS in terms of its performance indicator/s in relation to relavant MFOs, salient features and major information generated.<br>
                        3 - Write whether the identified IS is for development or for enchancement.<br>
                        4 - Indicate whether the IS is for in-house development, outsourcing, or a combination of both. The of ready-made software or off-the-shelf
                        software may also be considered as another option.<br>
                        5 - State the proposed computing scheme for each IS/SS. Refer to page ii-a.no 5 for the definition of computing scheme. <br>
                        6 - Indicate the specific office/group/unit within the organization that specifically use the IS (internal user/s). <br>
                        7 - Indicate all entities that are outside of the organization but make use of the system (external user/s). <br>
                        8 - Indicate the organizational unit for which the IS was developed (owner).
                    </p>
                </div>
                <div class="border-b-2 border-x-2 pb-5 pt-5">
                    <table class="border-2 border-solid border-black w-11/12 mx-10 mt-5">
                        <thead>
                            <tr class="border-2 border-solid border-black ml-3">
                                <th class="w-2/5 text-left pl-3">Name of Information System/Sub-system</th>
                                <td class="border-2 border-solid border-black ml-3 w-9/12">
                                    <TextAreaInput
                                        id="nameInformationSystem"
                                        type="text"
                                        class="block h-12 w-full"
                                        required
                                    />   
                                </td>
                            </tr>
                            <tr class="border-2 border-solid border-black ml-3">
                                <th class="w-2/5 text-left pl-3">Description</th>
                                <td class="border-2 border-solid border-black ml-3 w-9/12">
                                    <TextAreaInput
                                        id="description"
                                        type="text"
                                        class="block h-32 w-full"
                                        required
                                    />   
                                </td>
                            </tr>
                            <tr class="border-2 border-solid border-black ml-3">
                                <th class="w-2/5 text-left pl-3">Status</th>
                                <td class="border-2 border-solid border-black ml-3 w-9/12">
                                    <TextAreaInput
                                        id="nameInformationSystem"
                                        type="text"
                                        class="block h-10 w-full"
                                        required
                                    />   
                                </td>
                            </tr>
                            <tr class="border-2 border-solid border-black ml-3">
                                <th class="w-2/5 text-left pl-3">Development Strategy</th>
                                <td class="border-2 border-solid border-black ml-3 w-9/12">
                                    <TextAreaInput
                                        id="nameInformationSystem"
                                        type="text"
                                        class="block h-10 w-full"
                                        required
                                    />   
                                </td>
                            </tr>
                            <tr class="border-2 border-solid border-black ml-3">
                                <th class="w-2/5 text-left pl-3">Computer Scheme</th>
                                <td class="border-2 border-solid border-black ml-3 w-9/12">
                                    <TextAreaInput
                                        id="nameInformationSystem"
                                        type="text"
                                        class="block h-10 w-full"
                                        required
                                    />   
                                </td>
                            </tr>
                            <tr class="grid grid-rows grid-flow-col border-1 border-black">
                                <th class="row-span-3 border-r-2 border-black text-left ml-3">Users</th>
                                <th class="col-span-2 border-b-2 border-solid border-black">Internal</th>
                                <th class="row-span-2 col-span-2 border-solid border-black">External</th>
                            </tr>
                            <td class="border-2 border-solid border-black ml-3 w-9/12">
                                <TextAreaInput
                                    id="nameInformationSystem"
                                        type="text"
                                        class="block h-6 w-full"
                                        required
                                    />
                                    <TextAreaInput
                                    id="nameInformationSystem"
                                        type="text"
                                        class="block h-6 w-full"
                                        required
                                    />    
                            </td>   
                            <tr class="border-2 border-solid border-black ml-3">
                                <th class="w-2/5 text-left pl-3">Owner</th>
                                <td class="border-2 border-solid border-black ml-3 w-9/12">
                                    <TextAreaInput
                                        id="nameInformationSystem"
                                        type="text"
                                        class="block h-10 w-full"
                                        required
                                    />   
                                </td>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div> -->
        </form>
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
        }
    },
};
</script>