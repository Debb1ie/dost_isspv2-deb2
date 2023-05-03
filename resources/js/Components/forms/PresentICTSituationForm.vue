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
                                <InputLabel for="current_annual_budget" value="Current Annual ICT Budjet (Amount(₱))" />
                                <span class="text-red-700">*</span>
                        </span>

                        <div class="mt-2 mx-5">
                            <TextAreaInput
                                id="current_annual_budget"
                                type="number"
                                class="mt-1 block w-full h-10"
                                pattern="0-9"
                                required
                                v-model="form.current_annual_budget"
                
                            />
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        </div>  
                    </div>
                    <div class="grow w-full">
                        <span class="flex flex-row gap-2 mt-2 mx-5">
                                <InputLabel for="other_source_fund" value="Other source fund" />
                                <span class="text-red-700">*</span>
                        </span>

                        <div class="mt-2 mx-5">
                            <select class="w-full bg-gray-200" id="other_source_fund" v-model="form.other_source_fund">
                                <option value="gia">GIA</option>
                                <option value="gaa_mithi">GAA (MITHI)</option>
                                <option value="gaa_non_mithi">GAA (NON-MITHI)</option>
                                <option value="trust_fund">Trust Funds</option>
                            </select>
                            
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        </div>
                    </div>                    
                </div>
            </div>
            <div class="flex flex-row justify-end">
                <div class="flex flex-row gap-3">
                    <SecondaryButton>Cancel</SecondaryButton>
                    <button type="submit" 
                            class="inline-flex items-center px-10 py-3 ml-5 mr-10 bg-blue-900 border border-transparent rounded-md font-semibold text-sm text-white capitalize tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            wire:click.prevent="storePresentICT()"
                            @click="save(form)"> Save 
                    </button>
                   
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

            <div v-for="item,index in form" :key="item">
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
                                v-model="item.frontlineServices"
                            />
                            <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        </div>  
                    </div>
                    <div class="grow w-3/6">
                        <span class="flex flex-row mt-2 mx-5">
                                <InputLabel for="description" value="Description" />
                                <span class="text-red-700">*</span>
                        </span>
                
                        <div class="flex mt-1 mx-5">
                        
                                    <TextAreaInput
                                    id="legal-basis"
                                    type="text"
                                    class="mt-1 block w-full"
                                    required
                                    v-model="item.description"
                                    />
                            
                                <font-awesome-icon
                                                    icon="fa-solid fa-circle-plus"
                                                    class="ml-4 mx-2 my-5 text-2xl rounded-full"
                                                    @click="addRow"
                                        />
                                <font-awesome-icon
                                                icon="fa-solid fa-circle-minus"
                                                class="mx-2 my-5 text-2xl rounded-full"
                                                @click="removeRow(index)"
                                    />
                            
                                <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                        </div>
                    </div>                    
                </div>
            </div>
            </div>
            <div class="flex flex-row justify-end mx-5 my-5">
                <div class="flex flex-row gap-3">
                    <SecondaryButton>Cancel</SecondaryButton>
                    <PrimaryButton type="submit"> Save </PrimaryButton>
                </div>
            </div>
            
        </form>
    </div>
</template>

<script>
import { reactive } from "vue";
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
    name: "AddRemove",
    
    setup(){
        const form = reactive([
            {frontlineServices:'',description:''}
        ])
        const addRow = () =>{
            form.push({frontlineServices:'', description:''})
        }
        const removeRow = (index) =>{
            if(form.length > 1){
                form.splice(index,1)
            }
            
        }
        return{
            form,
            addRow,
            removeRow
        }
    },

    data() {
        return{
            current_annual_budget: null,
            other_source_fund: null,

        }
    },

    methods: {
        reset: function () {
            this.form = {
                current_annual_budget: null,
                other_source_fund: null,
            };
        },
        save: function (data) {
            this.$inertia.post("/store-annual", data, {
                onSuccess: () => {
                    this.reset();
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },
    },
};
</script>
