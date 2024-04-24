<template>
    <div class="mx-5 p-5 text-gray-700 bg-content border-content">
        <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert" id="successMessage" v-if="$page.props.flash.message && show"
            x-data="{shown: false, timeout: null}"
            x-init="clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000);">
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ showMessage.message }}
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-red-100 border-t-4 border-red-500 rounded-b text-red-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert" id="deleteMessage" v-if="$page.props.flash.delete && show"
            x-data="{shown: false, timeout: null}"
            x-init="clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000);">
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ showMessage.delete }}
                    </p>
                </div>
            </div>
        </div>

        <Modal :show="isOpen">


        </Modal>

        <div class="mt-6 bg-white rounded-pnl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mb-4 mr-4 ml-4">
            <div class="">
                <div class="flex flex-row justify-between p-5">
                    <div class="relative">
                        <input type="search" name="search" placeholder="Search..."
                            class="btn-circular h-10 px-5 pr-1 text-sm focus:outline-none square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" />
                        <button type="submit" class="absolute left-0 top-0 mt-2 ml-3 text-white">
                            <font-awesome-icon icon="fa-solid fa-magnifying-glass" color="white" />
                        </button>
                    </div>

                    <button type="submit" class="btn-circular square-md shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]" @click="openModal(true)">
                        <div class="flex flex-row justify-center items-center gap-2">
                            <font-awesome-icon icon="fa-solid fa-square-plus" />
                            <span>Add New</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import Modal from "../Modal.vue";
import TextInput from "../TextInput.vue";
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        Modal,
    },
    props: ["data", "errors", "title"],

    beforeMount() {

    },

    data() {
        return {

        };
    },
    // For Show Message
    watch: {
        '$page.props.flash': {
            handler() {
                this.show = true
                if (this.timeOut) {
                    clearTimeout(this.timeOut)
                }
                this.hide()
            },
            deep: true
        },
    },
    // === END === For Show Message

    computed: {
        // For Show Message

    },
    methods: {


    },
};
</script>
