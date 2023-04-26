<template>
    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
        <form @submit.prevent="submit">
            <div class="mx-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">Database Required</p>
                <div class="border-b-2 border-x-2 border-dotted bg-gray-400">
                    <p class="text-justify bg-gray-200 border-gray-300 text-sm px-3.5 py-3.5">
                        Fill in Instructions: <br>
                        C. Describe all databases to created or enhanced as shown in Part II.A, page 7(Diagram of IS Interface) Create a table for each database.<br>
                        1 - Write the name of Database<br>
                        2 - Describe each database in terms of its purpose and content in general.<br>
                        3 - Write whether the identified database is for build-up, for conversion or for migration.<br>
                        4 - Identify the IS that will make use of the database identified<br>
                        5 - Identify how or in what form you intend to store/preserve the data. <br>
                        6 - Indicate the specific office/group/unit within the organization that specifically uses the database (internal user/s). <br>
                        7 - Indicate all entities that are outside of the organization but make use of the database (external user/s). <br>
                        8 - Indicate the organizational unit that will manage the database (owner).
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
                                <th class="w-2/5 text-left pl-3">General Description</th>
                                <td class="border-2 border-solid border-black ml-3 w-9/12">
                                    <TextAreaInput
                                        id="description"
                                        type="text"
                                        class="block h-12 w-full"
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
                                <th class="w-2/5 text-left pl-3">Data Archiving/Storage Media</th>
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
            </div>
            <div class="flex flex-row justify-end mt-5">
                <div class="flex flex-row gap-3">
                    <SecondaryButton>Cancel</SecondaryButton>
                    <PrimaryButton type="submit"> Save </PrimaryButton>
                </div>
            </div>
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