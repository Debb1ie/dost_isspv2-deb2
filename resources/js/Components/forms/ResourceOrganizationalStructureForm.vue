<template>
    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
        <div
            class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert"
            v-bind="$page"
            v-if="$page.props.flash.message"
        >
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ $page.props.flash.message }}
                    </p>
                </div>
            </div>
        </div>
        <form @submit.prevent="submit">
            <div class="mx-5">
                <p
                    class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3"
                >
                    EXISTING ICT ORGANIZATIONAL STRUCTURE
                </p>
                <div class="border-2 border-dotted bg-gray-400">
                    <p
                        class="text-justify bg-gray-300 border-gray-500 text-sm px-3.5 py-3.5"
                    >
                        <i
                            >Fill-in Instructions: <br />
                            - Draw your existing ICT Organizational Structure.
                            Indicate number of permanent, contractual,
                            outsourced, or project-based manpower by position.
                            <br />
                            (Example: Computer Programmer III: permanent = 0,
                            contractual = 10, outsourced = 5, project-based = 2)
                        </i>
                    </p>
                </div>
                <div
                    class="border-b-2 border-x-2 pb-8 pt-5 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                >
                    <div class="mt-2 mx-5">
                        <input
                            type="file"
                            class="mt-1 block w-full bg-gray-100 file:text-sm file:bg-blue-900 file:text-white hover:file:bg-blue-600 file:py-1.5 file:px-3.5 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                            id="exist_ict_diagram"
                            name="exist_ict_diagram"
                            ref="photo"
                            @change="previewImage"
                        />
                    </div>
                    <div class="mt-2 mx-5">
                        <span class="flex flex-row"
                            >Description
                            <span class="text-red-700">*</span></span
                        >
                        <TextAreaInput
                            id="ict_struct_desc"
                            type="text"
                            class="mt-1 block w-full border-1 border-gray-300 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                            required
                            v-model="form.ict_struct_desc"
                        />
                    </div>
                </div>

                <p
                    class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-7"
                >
                    PROPOSED ICT ORGANIZATIONAL STRUCTURE
                </p>
                <div class="border-2 border-dotted bg-gray-400">
                    <p
                        class="text-justify bg-gray-300 border-gray-500 text-sm px-3.5 py-3.5"
                    >
                        <i
                            >Fill-in Instructions: <br />
                            - Illustrate your proposed ICT Organizational
                            Structure. Indicate number of permanent,
                            contractual, outsourced, or project-based manpower
                            by position.
                        </i>
                    </p>
                </div>
                <div
                    class="border-b-2 border-x-2 pb-8 pt-5 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                >
                    <div class="mt-2 mx-5">
                        <input
                            type="file"
                            class="mt-1 block w-full bg-gray-100 file:text-sm file:bg-blue-900 file:text-white hover:file:bg-blue-600 file:py-1.5 file:px-3.5 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                            id="proposed_ict_diagram"
                            name="proposed_ict_diagram"
                            ref="photo"
                            @change="previewImage"
                           
                        />
                    </div>
                    <div class="mt-2 mx-5">
                        <span class="flex flex-row"
                            >Description
                            <span class="text-red-700">*</span></span
                        >
                        <TextAreaInput
                            id="proposed_ict_desc"
                            type="text"
                            class="mt-1 block w-full border-1 border-gray-300 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                            required
                            v-model="form.proposed_ict_desc"
                        />
                    </div>
                </div>

                <p
                    class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-7"
                >
                    PLACEMENT OF THE PROPOSED ICT ORGANIZATIONAL STRUCTURE IN
                    THE AGENCY ORGANIZATIONAL CHART
                </p>
                <div class="border-2 border-dotted bg-gray-400">
                    <p
                        class="text-justify bg-gray-300 border-gray-500 text-sm px-3.5 py-3.5"
                    >
                        <i
                            >Fill-in Instructions: <br />
                            - Show how your proposed ICT organizational
                            structure will be placed in the Organizational
                            Chart. Specify what office will have direct
                            supervision and control over it.
                        </i>
                    </p>
                </div>
                <div
                    class="border-b-2 border-x-2 pb-8 pt-5 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                >
                    <div class="mt-2 mx-5">
                        <input
                            type="file"
                            class="mt-1 block w-full bg-gray-100 file:text-sm file:bg-blue-900 file:text-white hover:file:bg-blue-600 file:py-1.5 file:px-3.5 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                            id="placement_ict_diagram"
                            name="placement_ict_diagram"
                            ref="photo"
                            @change="previewImage"
                        />
                    </div>
                    <div class="mt-2 mx-5">
                        <span class="flex flex-row"
                            >Description
                            <span class="text-red-700">*</span></span
                        >
                        <TextAreaInput
                            id="placement_ict_desc"
                            type="text"
                            class="mt-1 block w-full border-1 border-gray-300 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]"
                            required
                            v-model="form.placement_ict_desc"
                        />
                    </div>
                </div>
            </div>

            <div class="flex flex-row justify-end mt-5">
                <div class="flex flex-row gap-3">
                    <!-- <SecondaryButton>Cancel</SecondaryButton> -->
                    <PrimaryButton
                        type="submit"
                        wire:click.prevent="storeResourceICTStruct();"
                        @click="save(form)"
                    >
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
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        Modal,
    },
    props: ["data", "errors", "title"],

    beforeMount() {
        this.getResourceICTStruct();
    },

    data() {
        return {
            isOpen: false,
            tableData: [],
            form: {
                exist_ict_diagram: null,
                ict_struct_desc: null,
                proposed_ict_diagram: null,
                proposed_ict_desc: null,
                placement_ict_diagram: null,
                placement_ict_desc: null,
            },
        };
    },
    methods: {
        previewImage: function (e) {
            console.log(e.target.value);
            this.form.exist_ict_diagram = e.target.files[0];
            this.form.placement_ict_diagram = e.target.files[0];
            this.form.proposed_ict_diagram = e.target.files[0];
        },

        getResourceICTStruct: function () {
            axios
                .get("http://127.0.0.1:8000/get-resource-ict")
                .then((res) => {
                    this.tableData = res.data;
                    console.log(this.tableData);
                    console.log(res.data);
                })
                .catch();
        },

        openModal: function (value) {
            this.isOpen = value;
        },
        closeModal: function () {
            this.isOpen = false;
        },

        reset: function () {
            this.form = {
                exist_ict_diagram: null,
                ict_struct_desc: null,
                proposed_ict_diagram: null,
                proposed_ict_desc: null,
                placement_ict_diagram: null,
                placement_ict_desc: null,
            };
        },

        save: function (data) {
            this.$inertia.post("/store-resource-ict", data, {
                onSuccess: () => {
                    this.reset();
                    this.getResourceICTStruct();
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },
    },
};
</script>
