<template>
    <div class="mx-5 pt-5 pb-10 text-gray-700 bg-white shadow-xl">
        <form @submit.prevent="submit">
            <div class=" mx-5">
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">CONCEPTUAL FRAMEWORK FOR INFORMATION SYSTEMS (DIAGRAM OF IS INTERFACE)</p>
                <div class="border-2 border-dotted bg-gray-400">
                    <p class="text-justify bg-gray-300 border-gray-500 text-sm px-3.5 py-3.5">
                        <i>Fill-in Instructions: <br>
                        - Present the general design of all ISs showing subsystems, linkages, source of data or information and databases. 
                        Use red symbols for ISs that are for development, blue symbols for ISs that are for enhancement, black symbols for ISs that are operational 
                        and continuing and green symbols for ISs/applications that will be availed from iGovPhil Program and other cross-agency ICT projects.
                        </i></p>
                </div>
                <div class="border-b-2 border-x-2 pb-5 pt-5 shadow-lg">
                    <div class="mt-2 mx-5">
                        <input type="file" class="border-2 mt-1 block w-full shadow-lg bg-white file:text-sm file:bg-blue-900 file:text-white hover:file:bg-blue-600 file:py-1.5 file:px-3.5"
                               id="conceptual_diagram"
                               ref="photo"
                               @change="previewImage"
                        >
                    </div>
                </div>
            </div>

            <div class="flex flex-row justify-end mt-5">
                <div class="flex flex-row gap-3">
                    <SecondaryButton>Cancel</SecondaryButton>
                    <PrimaryButton type="submit"
                        wire:click.prevent="store();"
                        @click="save(form);"> 
                        Save 
                    </PrimaryButton>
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
import axios from "axios";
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
            form:{
                conceptual_diagram: null,
            }
        }
    },
    methods: {
        openModal: function(value){
            this.isOpen=value;
        },
        previewImage:function (e){
            console.log(e.target.value)
            this.form.conceptual_diagram = e.target.files[0]
        },
        reset: function () {
            this.form = {
                conceptual_diagram: null,
            };
        },
        // save: function (data) {
        //     let form = new FormData();
        //     form.append('conceptual_diagram',this.form.conceptual_diagram);
        //     axios.post('http://127.0.0.1:8000/store-conceptualDiagram',form).then((res)=>{
        //         console.log(res);
        //         this.reset();
        //     }).catch((err) => {
        //         console.log(err);
        //     })
        // },    
        save: function (data) {
            this.$inertia.post("/store-conceptualDiagram", data, {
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