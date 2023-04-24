<template>
    <div class="mx-5 pb-5 p text-gray-700 bg-white">
        <form @submit.prevent="submit">
            <div class="pt-7 mx-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">CURRENT ANNUAL ICT BUDJET</p>
                <div class="border-b-2 border-x-2 border-dotted bg-gray-400">
                    <p class="text-justify bg-gray-200 border-gray-300 text-sm px-3.5 py-3.5">
                        Fill in Instructions: <br>
                        -Indicate the Total Annual ICT Budjet for the current fiscal year. Other possible sources of funds should indicated separately
                    </p>
                </div>
                <div class="flex border-b-2 border-x-2 pb-5 pt-5">
                    <div class="grow w-full">
                        <span class="flex flex-row gap-2 mt-2 mx-5">
                                <InputLabel for="currentAnnualBudjet" value="Current Annual ICT Budjet (Amount(₱))" />
                                <span class="text-red-700">*</span>
                        </span>

                        <div class="mt-2 mx-5">
                            <TextAreaInput
                                id="legal-basis"
                                type="number"
                                class="mt-1 block w-full h-10"
                                pattern="0-9"
                                required
                            />
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        </div>  
                    </div>
                    <div class="grow w-full">
                        <span class="flex flex-row gap-2 mt-2 mx-5">
                                <InputLabel for="otherFund" value="Other source fund" />
                                <span class="text-red-700">*</span>
                        </span>

                        <div class="mt-2 mx-5">
                            <select class="w-full bg-gray-200">
                                
                            </select>
                            
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        </div>
                    </div>                    
                </div>
            </div>

            <div class="mt-10 mx-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">FRONTLINE SERVICES</p>
                <div class="border-b-2 border-x-2 border-dotted bg-gray-400">
                    <p class="text-justify bg-gray-200 border-gray-300 text-sm px-3.5 py-3.5">
                        Fill in Instructions: <br>
                        Briefly describe in narrative form the current level of computerization of teh agency in terms of: (1) mission critical/frontline services, (2) office automation, and (3) web presence. 
                        Agency should be able to assess the extent of ICT use within the organization, indicate percentage (%) of computer literacy, and computer ratio/density. The narrative description presents 
                        the macro view of business operations and ICT situation e.g inter-agency applications, interoperability, standards, etc.
                    </p>
                </div>
                <div class="flex flex-row border-x-2 pb-5 pt-5">
                    <div class="grow w-13">
                        <span class="flex flex-row mt-2 mx-5">
                                <InputLabel for="frontlineServices" value="Name of Frontline Services" />
                                <span class="text-red-700">*</span>
                        </span>

                        <div class="mt-2 mx-5">
                            <TextAreaInput
                                id="legal-basis"
                                type="text"
                                class="mt-1 block w-full"
                                required
                            />
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        </div>  
                    </div>
                    <div class="grow w-3/6">
                        <span class="flex flex-row mt-2 mx-5">
                                <InputLabel for="otherFund" value="Description" />
                                <span class="text-red-700">*</span>
                        </span>

                        <div class="flex mt-1 mx-5">
                            <TextAreaInput
                                id="legal-basis"
                                type="text"
                                class="mt-1 block w-full"
                                required
                            />
                            <font-awesome-icon
                                                icon="fa-solid fa-circle-minus"
                                                class="mx-5 my-5 text-2xl bg-red-600 rounded-full"
                                    />
                           
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        </div>
                    </div>                    
                </div>
                <div class="flex flex-row border-b-2 border-x-2 pb-5 pt-5">
                    <div class="grow w-13">
                        <span class="flex flex-row mt-2 mx-5">
                                <InputLabel for="frontlineServices" value="Name of Frontline Services" />
                                <span class="text-red-700">*</span>
                        </span>

                        <div class="mt-2 mx-5">
                            <TextAreaInput
                                id="legal-basis"
                                type="text"
                                class="mt-1 block w-full"
                                required
                            />
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        </div>  
                    </div>
                    <div class="grow w-3/6">
                        <span class="flex flex-row mt-2 mx-5">
                                <InputLabel for="otherFund" value="Description" />
                                <span class="text-red-700">*</span>
                        </span>

                        <div class="flex mt-1 mx-5">
                            <TextAreaInput
                                id="legal-basis"
                                type="text"
                                class="mt-1 block w-full"
                                required
                            />
                            <font-awesome-icon
                                                icon="fa-solid fa-circle-plus"
                                                class="mx-5 my-5 text-2xl rounded-full"
                                    />
                           
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        </div>
                    </div>                    
                </div>
            </div>

            <!-- <div>
                <p class="font-bold">Present ICT Situation (Strategic Challenges)<span class="text-red-700">*</span></p>
                <div class="mt-2">

                    <TextAreaInput
                        id="legal-basis"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                </div>
            </div> -->
            <div class="flex flex-row justify-end mx-5">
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

export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
    },
    props: ["data", "errors", "title"],
    // data() {},
    methods: {},
};
</script>
