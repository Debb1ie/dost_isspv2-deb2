<template>
    <div class=" mt-4">
        <input type="file" ref="fileInput" @change="handleFileInputChange" accept="image/jpeg, image/png"
            style="display: none;" />
        <div class="border-2 border-dashed border-blue-500 rounded-lg px-4 py-6 cursor-pointer bg-gray-200 flex flex-col items-center justify-center"
            @dragover.prevent="handleDragOver" @drop="handleDrop">
            <font-awesome-icon icon="fa-solid fa-cloud-upload-alt" class="text-4xl text-gray-500" />
            <p class="mt-2 text-sm text-gray-500">Drag your file/s here</p>
            <p class="mt-2 text-sm text-gray-500">or</p>
            <button @click="openFileInput"
                class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg focus:outline-none hover:bg-blue-600">
                Browse
            </button>
            <p class="mt-4 text-sm text-gray-500">Maximum File Size: 10 MB</p>
        </div>
        <p v-if="errorMessage" class="text-red-500 mt-2">{{ errorMessage }}</p>
        <img v-if="imageUrl" :src="imageUrl" class="mt-4 rounded-lg shadow-md"
            style="max-width: 200px; max-height: 200px;" />
            <span class="ml-2 text-gray-700">{{ fileName }}</span>
    </div>
</template>

<script>
export default {
    data() {
        return {
            imageUrl: null,
            errorMessage: null
        };
    },
    methods: {
        handleFileInputChange(event) {
            const file = event.target.files[0];
            this.validateAndDisplayImage(file);
        },
        handleDragOver(event) {
            event.preventDefault();
        },
        handleDrop(event) {
            event.preventDefault();
            const file = event.dataTransfer.files[0];
            this.validateAndDisplayImage(file);
        },
        validateAndDisplayImage(file) {
            if (!file) return;

            if (!['image/jpeg', 'image/png'].includes(file.type)) {
                this.errorMessage = 'Please upload a JPEG or PNG image.';
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                this.errorMessage = 'Image size exceeds 10 MB limit.';
                return;
            }

            this.errorMessage = null;

            const reader = new FileReader();
            reader.onload = (e) => {
                this.imageUrl = e.target.result;
            };
            reader.readAsDataURL(file);

            this.fileName = file.name;
        },

        openFileInput() {
            this.$refs.fileInput.click();
        }
    }
};
</script>

<style scoped>
input[type="file"] {
    display: none;
}
</style>