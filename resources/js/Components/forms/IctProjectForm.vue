<template>
    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
        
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