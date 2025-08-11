<template>
    <div class="image-upload rounded-lg"> 
        <input type="file" ref="fileInput" :name="modelName" @change="handleFileInputChange" accept="image/jpeg, image/png"
            style="display: none;" :disabled="disabled" required />
        <div class="drop-zone rounded-lg cursor-pointer"
            @dragover.prevent="handleDragOver" @drop="handleDrop" @click.self="openFileInput">
            <center><div v-if="imageUrl && fileName" class="image-preview"> 
                <span title="Delete uploaded image" class="delete-icon disabled:cursor-not-allowed" @click="deleteImage" color="red" :disabled="disabled" :style="{ fontSize: deleteIconSize, marginTop: deleteIconMarginTop }">&#10006;</span>
                <img :src="imageUrl" alt="Uploaded Image" />
                <span class="ml-2 text-gray-700" :style="{ fontSize: textSize, marginTop: fileNameMarginTop }">{{ fileName }}</span>
                <hr class="mt-3 img-hr">
            </div></center>
            <font-awesome-icon
                icon="fa-solid fa-cloud-arrow-up"
                class="icon-large" :style="{ fontSize: iconSize, marginTop: iconMarginTop }" color="#0C6787" />
            <p class="mt-4 text-base" :style="{ fontSize: textSize, marginTop: dragTextMarginTop }">Drag your file/s here</p>
            <p class="mt-4 text-base" :style="{ fontSize: textSize, marginTop: orTextMarginTop  }">or</p>
            <button type="button" @click="openFileInput"
                class="hover:bg-blue-600 text-base disabled:cursor-not-allowed"
                :style="{ fontSize: buttonSize, padding: buttonPadding, marginTop: buttonMarginTop }"
                :disabled="disabled">
                Browse
            </button>
            <p class="mt-5 text-sm text-gray-400" :style="{ fontSize: textSize, marginTop: fileSizeMarginTop }">Maximum file size: 20 MB</p>
        </div>
    </div>
</template>
<script>
import Swal from "sweetalert2";
export default {
    props: {
        modelName: {
            type: String,
            required: true
        },
        initialValue: {
            type: String,
            default: ''
        },
        disabled: {
            type: Boolean,
            default: false
        },
        iconSize: {
            type: String,
            default: '36px', // Default size for the icon
        },
        textSize: {
            type: String,
            default: '14px', // Default size for the text labels
        },
        buttonSize: {
            type: String,
            default: '14px', // Default size for the button text
        },
        buttonPadding: {
            type: String,
            default: '6px 12px', // Default padding for the button
        },
        deleteIconSize: {
            type: String,
            default: '16px', // Default size for the delete icon
        },
         // Margin Props
        iconMarginTop: {
            type: String,
            default: '18px',
        },
        fileNameMarginTop: {
            type: String,
            default: '10px',
        },
        dragTextMarginTop: {
            type: String,
            default: '10px',
        },
        orTextMarginTop: {
            type: String,
            default: '10px',
        },
        buttonMarginTop: {
            type: String,
            default: '14px',
        },
        fileSizeMarginTop: {
            type: String,
            default: '14px',
        },
        deleteIconMarginTop: {
            type: String,
            default: '0px',
        }
    },
    data() {
        return {
            imageUrl: null,
            fileName: '', // Initialize with empty string
        };
    },
    mounted() {
        // console.log('Initial value:', this.initialValue);
        // Set initial value if provided
        this.displayImage(this.initialValue);
    },
    methods: {
        displayImage(file){
            if (file) {
                this.fileName = file;
                // Optional: Load the image preview if needed
                this.imageUrl = `/storage/file_uploads/${this.fileName}`;
                this.$emit('file-selected', this.fileName, this.modelName);
            }else{
                this.imageUrl = null;
                this.fileName = "";
                this.$refs.fileInput.value = '';
                this.$emit('file-selected', '', this.modelName);
            }
        },
        handleFileInputChange(event) {
            const file = event.target.files[0];
            if (file) {
                // Do something with the selected file
                console.log('File selected:', file);
                // Emit the file along with the modelName to the parent component
                this.$emit('file-selected', file, this.modelName);
            }
            this.validateAndDisplayImage(file);
        },
        handleDragOver(event) {
            if(this.disabled)
                return;
            event.preventDefault();
        },
        handleDrop(event) {
            if(this.disabled)
                return;
            event.preventDefault();
            const file = event.dataTransfer.files[0];
            const droppedFiles = event.dataTransfer.files;
            // If files are dropped, trigger file input change event with the dropped file
            if (droppedFiles.length > 0) {
                this.$refs.fileInput.files = droppedFiles;
                this.$emit('file-selected', file, this.modelName);
                this.$emit('clear-error');
            }
            this.validateAndDisplayImage(file);
        },
        validateAndDisplayImage(file) {
            if (!file) return;

            // --- CHANGE THIS BLOCK ---
            if (!['image/jpeg', 'image/png'].includes(file.type)) {
                this.errorMessage = 'Please upload a file in JPEG and PNG format only.';
                this.fileName = "";
                this.$refs.fileInput.value = ''; // Clear the input
                this.$emit('error-message', this.errorMessage); // <-- EMIT THE ACTUAL MESSAGE
                return;
            }

            // --- AND CHANGE THIS BLOCK ---
            if (file.size > 20 * 1024 * 1024) {
                this.errorMessage = 'The file you are trying to upload is too large. Please ensure it is 20MB or less.';
                this.fileName = "";
                this.$refs.fileInput.value = ''; // Clear the input
                this.$emit('error-message', this.errorMessage); // <-- EMIT THE ACTUAL MESSAGE
                return;
            }

            // --- When validation is successful ---
            this.errorMessage = null;
            this.$emit('clear-error'); // You already have this, which is good

            const reader = new FileReader();
            reader.onload = (e) => {
                this.imageUrl = e.target.result;
            };
            reader.readAsDataURL(file);

            this.fileName = file.name;
        },

        openFileInput() {
            this.$refs.fileInput.click();
        },
        //Delete Image file/s
        deleteImage() {
            if(this.disabled)
                return;
            event.preventDefault();
            Swal.fire({
                    title: "Are you sure you want to delete this image?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#ea0606",
                    cancelButtonColor: "#8392ab",
                    confirmButtonText: "Delete",
                    cancelButtonText: "Cancel",
                    reverseButtons: true,
                    focusCancel: true,
                }).then((result) => {
                    if (result.isConfirmed == true) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Uploaded image deleted successfully.',
                            confirmButtonColor: '#0c6bcb',
                        }).then(() => {
                            this.imageUrl = null;
                            this.fileName = "";
                            this.$refs.fileInput.value = '';
                            this.$emit('error-message', 'This field is required.');
                            //this.errorMessage = 'This field is required.';
                            this.$emit('file-selected', '', this.modelName);
                        });
                    }
                });  
        },
        clearImage(){
            this.imageUrl = '';
            this.fileName = "";
            this.$refs.fileInput.value = '';
        }
    },
    watch: {
        //retreive file uploads from method in resource requirements
        initialValue(newVal) {
            this.fileName = newVal;
            this.imageUrl = `/storage/file_uploads/${newVal}`;
            this.$emit('file-selected', newVal, this.modelName);
        }
    },
};
</script>

<style scoped>
input[type="file"] {
    display: none;
}
</style>