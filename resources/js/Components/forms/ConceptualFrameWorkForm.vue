<template>
    <div class="mx-5 pt-5 pb-10 text-gray-700 bg-white">
        <form @submit.prevent="submit">
            <div class=" mx-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">Conceptual Framework</p>
                <div class="border-b-2 border-x-2 border-dotted bg-gray-400">
                    <p class="text-justify bg-gray-200 border-gray-300 text-sm px-3.5 py-3.5">
                        Fill in Instructions: <br>
                        A. Present the general design of all ISs showing subsystems, linkages, source of data or information and databases. Refer to <b>Annex A-2</b> for
                           an example of Conceptual Framework of IS. Use red symbols for ISs that are for development, blue symbols for ISs that are for 
                           enchancement, black symbols for ISs that are operational and continuing and green symbols for ISs/applications that will be availed from  
                           iGovPhil Program and other cross-agency ICT projects. (Please see <b>Annex A-3</b> for the Catalogue of Shared Services that will be provided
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