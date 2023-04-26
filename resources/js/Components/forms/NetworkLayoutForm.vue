<template>
    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
        <form @submit.prevent="submit">
            <div class=" mx-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">Network Layout</p>
                <div class="border-b-2 border-x-2 border-dotted bg-gray-400">
                    <p class="text-justify bg-gray-200 border-gray-300 text-sm px-3.5 py-3.5">
                        Fill in Instructions: <br>
                        D. Present the general design of proposed network achitecture showing the retained and proposed infrastructure including the number of data 
                           centers, servers and capacity requirements (e.g bandwidth requirement per site). Use red symbols if for development, blue symbols if for 
                           enhancement, black symbols if operational and continuing and green symbols if will be availed from iGovPhil Program and other cross-
                           agency ICT projects. (Please see <b>Annex A-3</b> for the Catalogue of Shared Servicesthat will be provided by iGovPhil and other cross-agency
                           projects.) Refers to <b>Annex A-4.1</b> and <b>Annex A-4.2</b> for examples of a cross-agency and internal network layouts, respectively.
                    </p>
                </div>
                <div class="border-b-2 border-x-2 pb-5 pt-5">
                    <div class="mt-2 mx-5">
                        <span class="flex flex-row gap-2">
                            <InputLabel for="network-layout-IS" value="Network Layout" />
                            <span class="text-red-700">*</span>
                        </span>
                        <input type="file" class="mt-1 block w-full bg-gray-100 file:text-sm file:bg-blue-900 file:text-white hover:file:bg-blue-600 file:py-1.5 file:px-3.5">
                    </div>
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