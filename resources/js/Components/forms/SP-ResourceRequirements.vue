<template>
    <!-- flash message -->
    <div class="mx-5 pt-2 p-5 text-gray-700 bg-white rounded-b-2xl rounded-r-2xl bg-sidebar">
        <form @submit.prevent="submit">
            <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8 "
                role="alert" v-bind="$page" v-if="$page.props.flash.message">
                <div class="flex">
                    <div>
                        <p class="text-sm">
                            {{ $page.props.flash.message }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- office productivity -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <div class="flex items-center justify-between">

                        <!-- Text -->
                        <p class="font-bold text-blue text-lg pt-5 pb-1 px-5">
                            OFFICE PRODUCTIVITY
                        </p>

                        <div class="flex items-end justify-between">

                            <!-- search icon -->
                            <button @click="" type="" class="flex-shrink-0 py-2">
                                <font-awesome-icon icon="fa-solid fa-magnifying-glass" style="color: #0B6687" />
                            </button>

                            <!-- add new internal ict projects -->
                            <button @click="openModal(true)" type="submit"
                                class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-xl">
                                <font-awesome-icon icon="fa-solid fa-plus pr" style="color: #ffffff" /> Add New
                            </button>

                        </div>
                    </div>

                    <div class="bg-white text-sm">
                        <div class="flex justify-center py-5 px-5">
                            <!-- table -->
                            <table class="w-full border-2 border-collapse border-gray-300">
                                <thead class="border mx-5 text-white bg-sidebar">
                                    <!-- columns (head) -->
                                    <tr class="border mx-5 p-3 text-white">
                                        <td rowspan="2" scope="col"
                                            class="mx-5 pl-5 text-white border-white border-r-2 border-b-2">
                                            <b>ITEM (Allotment Class / Object of Expenditures)</b>
                                        </td>
                                        <td rowspan="2" scope="col"
                                            class="mx-5 pl-5 text-left text-white border-r-2 border-white">
                                            <b>NAME OF OFFICE / ORGANIZATIONAL UNITS</b>
                                        </td>
                                        <td colspan="3" scope="colgroup" class="mx-5 p-3 text-center text-white">
                                            <b>PROPOSED NUMBER OF UNITS</b>
                                        </td>
                                    </tr>
                                    <tr class="border mx-5 p-3 text-black text-center bg-container">
                                        <td scope="col"
                                            class="mx-5border-white text-black text-center border-r-2 border-b-2">
                                            Year 1
                                        </td>
                                        <td scope="col"
                                            class="mx-5 border-white text-black text-center border-r-2 border-b-2">
                                            Year 2
                                        </td>
                                        <td scope="col"
                                            class="mx-5 border-white text-black text-center border-r-2 border-b-2">
                                            Year 3
                                        </td>
                                    </tr>
                                </thead>


                                <tbody>
                                    <tr>
                                        <td rowspan="3"
                                            class="py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                            sAMPLE
                                        </td>
                                        <td rowspan="3"
                                            class="py-3 px-5 text-left align-text-top border-gray-300 border-b-2 border-r-2">
                                            sAMPLE
                                        </td>
                                        <td
                                            class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                            <!-- Content for Year 1 -->
                                            1
                                        </td>
                                        <td
                                            class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                            <!-- Content for Year 2 -->
                                            1
                                        </td>
                                        <td
                                            class="py-3 px-5 text-center align-text-top border-gray-300 border-b-2 border-r-2">
                                            <!-- Content for Year 3 -->
                                            2
                                        </td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ict organizational structure -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <p class="font-bold text-blue text-lg pt-5 pb-1 px-5 ">
                        ICT ORGANIZATIONAL STRUCTURE
                    </p>

                    <!-- existing ict organizational structure -->
                    <div class="bg-white text-sm px-5 py-5 pb-0">

                        <strong class="py-3 text-sm">Existing ICT Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="text-sm py-3">
                            Draw your existing ICT Organizational Structure.
                            Indicate number of permanent, contractual,
                            outsourced, or project-based manpower by position.
                        </p>

                        <!-- <FileUpload class="bg-transparent overflow-hidden" hidden/> -->
                        <div class="mt-8 mx-5">
                            <div class="image-upload rounded-lg">
                                <div class="drop-zone rounded-lg" @drop="dropHandler_exist" @dragover.prevent
                                    :class="{ 'drag-over': isDragOver_exist }">

                                    <center>
                                        <div v-if="image_exist" class="image-preview">
                                            <span class="delete-icon" @click="deleteImage('img_exist');">&#10006;</span>
                                            <img :src="image_exist" alt="Uploaded Image">
                                            <hr class="mt-5 img-hr">
                                        </div>
                                    </center>
                                    <font-awesome-icon icon="fa-solid fa-cloud-arrow-up" class="icon-large mt-4"
                                        color="#0C6787" /><br>
                                    <p class="mt-4">Drag and drop your filesss here<br> or</p><br>
                                    <button type="button" @click="openFileInput_exist">Browse</button>
                                    <input ref="fileInput_exist" type="file" name="file_existing_structure"
                                        id="file_existing_structure" style="display: none;" @change="fileSelected_exist"
                                        accept="image/*" required />
                                    <p class="mt-4 text-gray-400">Maximum file size: 10 MB</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- proposed ict organizational structure -->
                    <div class="bg-white text-sm px-5 py-5 pb-0">

                        <strong class="py-3 text-sm">Proposed ICT Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="text-sm py-3">
                            Illustrate your proposed ICT Organizational
                            Structure. Indicate number of permanent,
                            contractual, outsourced, or project-based manpower
                            by position.
                        </p>

                        <!-- <FileUpload class="bg-transparent overflow-hidden" hidden/> -->
                        <div class="mt-8 mx-5">
                            <div class="image-upload rounded-lg">
                                <div class="drop-zone rounded-lg" @drop="dropHandler_proposed" @dragover.prevent
                                    :class="{ 'drag-over': isDragOver_proposed }">
                                    <center>
                                        <div v-if="image_proposed" class="image-preview">
                                            <span class="delete-icon"
                                                @click="deleteImage('img_proposed');">&#10006;</span>
                                            <img :src="image_proposed" alt="Uploaded Image" />
                                            <hr class="mt-5 img-hr">
                                        </div>
                                    </center>
                                    <font-awesome-icon icon="fa-solid fa-cloud-arrow-up" class="icon-large mt-4"
                                        color="#0C6787" /><br>
                                    <p class="mt-4">Drag and drop your file here<br> or</p><br>
                                    <button type="button" @click="openFileInput_proposed">Browse</button>
                                    <input ref="fileInput_proposed" type="file" name="file_proposed_structure"
                                        id="file_proposed_structure" style="display: none;"
                                        @change="fileSelected_proposed" accept="image/*" required />
                                    <p class="mt-4 text-gray-400">Maximum file size: 10 MB</p>
                                </div>
                            </div>
                            <p v-if="errors.file_org_chart" class="text-red-500 text-xs text-error">{{
            errors.file_org_chart[0] }}</p>
                        </div>
                    </div>

                    <!-- placement of the proposed ict organizational structure in the agency organizational chart -->
                    <div class="bg-white text-sm px-5 py-5 pb-0">

                        <strong class="py-3 text-sm">Placement of the Proposed ICT Organizational Structure in the
                            Agency Organizational Structure </strong>
                        <span class="text-red-700">*</span>

                        <p class="text-sm py-3">
                            Show how your proposed ICT organizational
                            structure will be placed in the Organizational
                            Chart. Specify what office will have direct
                            supervision and control over it.
                        </p>

                        <!-- <FileUpload class="bg-transparent overflow-hidden" hidden/> -->
                        <div class="mt-8 mx-5">
                            <div class="image-upload rounded-lg">
                                <div class="drop-zone rounded-lg" @drop="dropHandler_placement" @dragover.prevent
                                    :class="{ 'drag-over': isdragOver_placement }">
                                    <center>
                                        <div v-if="image_placement" class="image-preview">
                                            <span class="delete-icon"
                                                @click="deleteImage('img_placement');">&#10006;</span>
                                            <img :src="image_placement" alt="Uploaded Image" />
                                            <hr class="mt-5 img-hr">
                                        </div>
                                    </center>
                                    <font-awesome-icon icon="fa-solid fa-cloud-arrow-up" class="icon-large mt-4"
                                        color="#0C6787" /><br>
                                    <p class="mt-4">Drag and drop your file here<br> or</p><br>
                                    <!-- <input type="file" @change="fileSelected" /> -->
                                    <button type="button" @click="openFileInputOC">Browse</button>
                                    <input ref="fileInput_placement" type="file" name="file_placement_structure"
                                        id="file_placement_structure" style="display: none;" @change="fileSelected_placement"
                                        accept="image/*" required />
                                    <p class="mt-4 text-gray-400">Maximum file size: 10 MB</p>
                                </div>
                            </div>
                            <p v-if="errors.file_org_chart" class="text-red-500 text-xs text-error">{{
            errors.file_org_chart[0] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-row justify-end">

                <!-- Cancel button -->
                <button type="button"
                    class="inline-flex items-center px-10 py-3 mb-5 ml-5 mr-2 bg-container border border-transparent rounded-xl font-semibold text-sm text-black capitalize tracking-widest hover:bg-white focus:bg-white active:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    @click="cancel">
                    Cancel
                </button>

                <!-- Save button -->
                <button type="submit"
                    class="inline-flex items-center px-10 py-3 mb-5 ml-5 mr-5 bg-white border border-transparent rounded-xl font-semibold text-sm text-black capitalize tracking-widest hover:bg-teal-100 focus:bg-white active:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    wire:click.prevent="storeOrgStruct(); storeISnetwork()" @click="save(form); save2(network);">
                    Save
                </button>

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
import TextInput from "../TextInput.vue";
import TextEditor from "../TextEditor.vue";
import FileUpload from "../FileUpload.vue";
import axios from "axios";
import Swal from "sweetalert2";

export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        TextEditor,
        FileUpload,
    },
    props: ["data", "errors", "title"],
    data() {
        return {
            form: {

            },

            existing_org_structure: '',
            proposed_org_structure: '',
            placement_org_structure: '',

            image_exist: '',
            image_proposed: '',
            image_placement: '',

            errors: {},
        };
    },

    setup() {
        return {

        };
    },

    methods: {

        // existing org structure methods
        dropHandler_exist(event) {
            event.preventDefault();
            this.isDragOver_exist = false;

            // handle dropped files
            this.handleFiles_exist(event.dataTransfer.files);

            // handle dropped files
            const droppedFiles_exist = event.dataTransfer.files;

            // if files are dropped, trigger file input change event with the dropped file
            if (droppedFiles_exist.length > 0) {
                this.$refs.fileInput_exist.files = droppedFiles_exist;
                this.errors.file_existing_structure = [''];
            }
        },
        openFileInput_exist() {
            this.$refs.fileInput_exist.click();
        },
        handleFiles_exist(files) {
            if (!files.length) return;
            const reader = new FileReader();
            reader.onload = e => {
                this.image_exist = e.target.result;
            };
            reader.readAsDataURL(files[0]);
        },
        fileSelected_exist(event) {
            this.handleFiles_exist(event.target.files);
            this.errors.file_existing_structure = [''];
        },

        // proposed org structure methods
        dropHandler_proposed(event) {
            event.preventDefault();
            this.isDragOver_proposed = false;
            // handle dropped files
            this.handleFiles_proposed(event.dataTransfer.files);
            // handle dropped files
            const droppedFiles_proposed = event.dataTransfer.files;
            // if files are dropped, trigger file input change event with the dropped file
            if (droppedFiles_proposed.length > 0) {
                this.$refs.fileInput_proposed.files = droppedFiles_proposed;
                this.errors.file_proposed_structure = [''];
            }
        },
        openFileInput_proposed() {
            this.$refs.fileInput_proposed.click();
        },
        handleFiles_proposed(files) {
            if (!files.length) return;
            const reader = new FileReader();
            reader.onload = e => {
                this.image_proposed = e.target.result;
            };
            reader.readAsDataURL(files[0]);
        },
        fileSelected_proposed(event) {
            this.handleFiles_proposed(event.target.files);
            this.errors.file_proposed_structure = [''];
        },

        // placement org structure methods
        dropHandler_placement(event) {
            event.preventDefault();
            this.isDragOver_placement = false;
            // handle dropped files
            this.handleFiles_placement(event.dataTransfer.files);
            // handle dropped files
            const droppedFiles_placement = event.dataTransfer.files;
            // if files are dropped, trigger file input change event with the dropped file
            if (droppedFiles_placement.length > 0) {
                this.$refs.fileInput_placement.files = droppedFiles_placement;
                this.errors.file_placement_structure = [''];
            }
        },
        openFileInput_placement() {
            this.$refs.fileInput_placement.click();
        },
        handleFiles_placement(files) {
            if (!files.length) return;
            const reader = new FileReader();
            reader.onload = e => {
                this.image_placement = e.target.result;
            };
            reader.readAsDataURL(files[0]);
        },
        fileSelected_placement(event) {
            this.handleFiles_placement(event.target.files);
            this.errors.file_placement_structure = [''];
        },

        // delete image file/s
        deleteImage(type) {

            if (type == 'img_exist') {
                this.image_exist = null;
                this.existing_org_structure = "";
                this.$refs.fileInput_exist.value = null;
                this.errors.file_existing_structure = ['This field is required.'];
            } else if (type == 'img_proposed') {
                this.image_proposed = null;
                this.proposed_org_structure = "";
                this.$refs.fileInput_proposed.value = null;
                this.errors.file_proposed_structure = ['This field is required.'];
            } else if (type == 'img_placement') {
                this.image_placement = null;
                this.placement_org_structure = "";
                this.$refs.fileInput_placement.value = null;
                this.errors.file_placement_structure = ['This field is required.'];
            }
        },

        // preview image file/s
        previewImage: function (e) {
            console.log(e.target.value);
            this.form.orgChart = e.target.files[0];
        },

        // save image file/s
        async saveICTStructure() {
            try {
                const formData = new FormData();

                const fileInput_exist = document.getElementById('file_existing_structure');
                const file_exist = fileInput_exist.files[0];
                const fileInput_proposed = document.getElementById('file_proposed_structure');
                const file_proposed = fileInput_proposed.files[0];
                const fileInput_placement = document.getElementById('file_placement_structure');
                const file_placement = fileInput_placement.files[0];

                // append the 3 image files
                formData.append('file_existing_structure', file_exist === undefined ? '' : file_exist);
                formData.append('file_proposed_structure', file_proposed === undefined ? '' : file_proposed);
                formData.append('file_placement_structure', file_placement === undefined ? '' : file_placement);

                const response = await axios.post(
                    '/store-ict-structure', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }
                );

                console.log(response.data);
                if (response.data.status === 'validation') {
                    // Update errors object with validation errors
                    this.errors = response.data.errors;
                } else if (response.data.status === 'failed') {
                    // Handle other failure cases, if any
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.data.error,
                    });
                } else {
                    // Success case
                    Swal.fire({
                        icon: 'success',
                        title: 'Successfully Saved Agency Profile.',
                        confirmButtonColor: '#0c6bcb',
                    }).then(() => {
                        window.location.reload();
                    });
                }

            } catch (error) {
                // handle network errors or other unexpected errors
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'There was a problem with the form submission.',
                });
                console.error('There was a problem with the fetch operation:', error);
            }
        },

        reset: function () {
            this.deleteImage('img_exist');
            this.deleteImage('img_proposed');
            this.deleteImage('img_placement');
        }
    },
};
</script>