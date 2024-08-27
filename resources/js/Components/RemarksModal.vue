<template>
    <Modal
        :show="show"
        :max-width="maxWidth"
        :closeable="closeable"
        @open="openRevise"
        @close="close"
    >
        <div>
            <div>
                <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                    Remarks
                    <button @click="close">
                        <div>
                            <font-awesome-icon icon="fa-solid fa-xmark" class="text-xl rounded-full"
                                style="color: #000" />
                        </div>
                    </button>
                </p>
            </div>
        </div>
        <div class="m-3 text-gray-700">
            <form>
                <div class="border-b border-gray-400"></div>
                <div class="mt-6 mx-5">
                    <input type="hidden"/>
                    <span class="flex flex-row text-base">Remarks</span>
                    <textarea id="remarks" type="text"
                        class="my-1 block w-72 border-gray-400 w-full rounded-md bxs-none" rows="4"
                        v-model = "remarks" required @input="clearError"></textarea>
                    <p v-if="errors.remarks" class="text-red-500 text-sm text-error">{{ errors.remarks }}</p>
                </div>
                <div class="border-b border-gray-400 mt-8"></div>
                <!-- save and update button -->
                <div class="mt-8 flex flex-row justify-end">
                    <div class="flex flex-row gap-1">
                        <SecondaryButton class="border-btn text-base no_spacing" @click="close">Cancel</SecondaryButton> 
                    </div>
                    <PrimaryButton type="button" class="bg-sidebar text-base no_spacing"
                        @click="validateAndConfirm">
                        Save
                    </PrimaryButton>
                </div>
            </form> 
        </div>
    </Modal>
</template>
<script setup>
import Modal from './Modal.vue';
import { ref } from 'vue';
import PrimaryButton from "./PrimaryButton.vue";
import SecondaryButton from "./SecondaryButton.vue";
import InputLabel from './InputLabel.vue';

const emit = defineEmits(['close', 'confirm', 'open']);
const remarks = ref('');
const errors = ref({});

defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    maxWidth: {
        type: String,
        default: '2xl',
    },
    closeable: {
        type: Boolean,
        default: true,
    },
    InputLabel,
    PrimaryButton,
    SecondaryButton,
    Modal,
});

const close = () => {
    errors.value.remarks = null;
    remarks.value = null;
    emit('close');
};

const openRevise = () => {
    errors.value.remarks = null;
    remarks.value = 'Your ISSP is now open for Revision.';
    emit('open');
};

const confirm = () => {
    emit('confirm', remarks.value);
    setTimeout(() => { // So it will null the field just in time the remarks closes.
        remarks.value = null;
    }, 1000);
};

const clearError = () => {
    if (remarks.value) {
        errors.value.remarks = null;
    }else{
        errors.value.remarks = 'This field is required.';
    }
};

const validateAndConfirm = () => {
    if (!remarks.value) {
        errors.value.remarks = 'This field is required.';
    } else {
        errors.value.remarks = null;
        confirm();
    }
};
</script>
