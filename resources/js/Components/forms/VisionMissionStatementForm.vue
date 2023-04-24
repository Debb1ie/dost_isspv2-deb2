<template>
  
    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
        <form @submit.prevent="submit">      
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mx-5 pb-5">Mandate</p>
                <div class="border-b-2 border-x-2 border-dotted mx-5 bg-gray-400">
                    <p class="text-justify bg-gray-200 border-gray-300 text-sm px-3.5 py-3.5">
                        Fill in Instructions: <br>
                        -State the legal basis for the creation of the organization and should likewise describe the major as indicated/mandated in the legal basis.<br>
                        -Illustrate the agency and its linkages with its clientele, stakeholders, beneficiaries and other organizations/institutions whether in goverment, private or non-government institutions that greatly
                         help/contribute in the attainment of the agency's MFOs.
                    </p>
                </div>
                <div class="border-b-2 border-x-2 pb-5 pt-5 mx-5">
                    <div class="mt-2 mx-5">
                        <span class="flex flex-row gap-2">
                            <InputLabel for="legal-basis" value="Legal Basis" />
                            <span class="text-red-700">*</span>
                        </span>

                        <TextAreaInput
                            id="legal-basis"
                            type="text"
                            class="mt-1 block w-full"
                            required
                        />
                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                    </div>
                    <div class="mt-2 mx-5">
                        <span class="flex flex-row gap-2">
                            <InputLabel for="function" value="Functions" />
                            <span class="text-red-700">*</span>
                        </span>

                        <TextAreaInput
                            id="function"
                            type="text"
                            class="mt-1 block w-full"
                            required
                        />
                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                    </div>
                   
                    <div class="mt-2 mx-5">
                        <span class="flex flex-row gap-2">
                            <InputLabel for="functional-interface-chart" value="Functional Interface chart" />
                            <span class="text-red-700">*</span>
                        </span>
                        <input type="file" class="mt-1 block w-full bg-gray-100 file:text-sm file:bg-blue-900 file:text-white hover:file:bg-blue-600 file:py-1.5 file:px-3.5">
                    </div>
                </div>
                
        
            <div class="mt-7 mx-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">Vision</p>
                <div class="border-b-2 border-x-2 border-dotted bg-gray-400">
                    <p class="text-justify bg-gray-200 border-gray-300 text-sm px-3.5 py-3.5">
                        Fill in Instructions: <br>
                        -State the wishful projection of the organizatin into the future; a statement of what your organization wants to become; an intuitive picture of an end state
                    </p>
                </div>
                <div class="border-b-2 border-x-2 pb-5 pt-5">
                    <span class="flex flex-row gap-2 mt-2 mx-5">
                            <InputLabel for="vision" value="Vision Statement" />
                            <span class="text-red-700">*</span>
                    </span>

                    <div class="mt-2 mx-5">
                        <TextAreaInput
                            id="vsn_statement"
                            type="text"
                            class="mt-1 block w-full"
                            required
                        />
                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                    </div>
                </div>
            </div>

            <div class="mt-7 mx-5 mb-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">Mission</p>
                <div class="border-b-2 border-x-2 border-dotted bg-gray-400">
                    <p class="text-justify bg-gray-200 border-gray-300 text-sm px-3.5 py-3.5">
                        Fill in Instructions: <br>
                        - State the organization's scope and operations that assert its basic purpose, specify its principal products/services that set it apart/distinguish it from others
                    </p>
                </div>
                <div class="border-b-2 border-x-2 pb-5 pt-5">
                    <span class="flex flex-row gap-2 mt-2 ml-5">
                            <InputLabel for="mission" value="Mission Statement" />
                            <span class="text-red-700">*</span>
                    </span>
                    <div class="mt-2 mx-5">
                        <TextAreaInput
                            id="msn-statement"
                            type="text"
                            class="mt-1 block w-full"
                            required
                        />
                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                    </div>
                </div>
            </div>
            
            <div class="flex flex-row justify-end">
                <div class="flex flex-row gap-3">
                    <SecondaryButton>Cancel</SecondaryButton>
                    <PrimaryButton type="submit"> Save </PrimaryButton>
                </div>
            </div>
        </form>
    </div>
    <!-- <Modal :show="isOpen">
        HelloWorld
    </Modal>
    <button @click="openModal(true)">
        Anybutton
    </button> -->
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
