<template>
    <!-- <div class="w-10 bg-blue-600 p-5 sticky top-0">
        <div class="flex flex-row justify-between text-2xl">
            <font-awesome-icon icon="fa-square-plus" style="color: none" />
        </div>
    </div> -->

    <div class="flex flex-row justify-between p-5">
        <PrimaryButton type="submit" style="color: none">
            <div class="flex flex-row justify-center items-center gap-2">
                <font-awesome-icon icon="fa-solid fa-square-plus" />
                <span>Add New</span>
            </div>
        </PrimaryButton>
         
            <!--Search button-->
            <div class="relative text-gray-600">
                <input type="search" name="serch" placeholder="Search" class="bg-white h-10 px-5 pr-10 rounded-full text-sm focus:outline-none">
                <button type="submit" class="absolute right-0 top-0 mt-3 mr-4">
                    <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="Capa_1" x="0px" y="0px" viewBox="0 0 56.966 56.966" style="enable-background:new 0 0 56.966 56.966;" xml:space="preserve" width="512px" height="512px">
                    <path d="M55.146,51.887L41.588,37.786c3.486-4.144,5.396-9.358,5.396-14.786c0-12.682-10.318-23-23-23s-23,10.318-23,23  s10.318,23,23,23c4.761,0,9.298-1.436,13.177-4.162l13.661,14.208c0.571,0.593,1.339,0.92,2.162,0.92  c0.779,0,1.518-0.297,2.079-0.837C56.255,54.982,56.293,53.08,55.146,51.887z M23.984,6c9.374,0,17,7.626,17,17s-7.626,17-17,17  s-17-7.626-17-17S14.61,6,23.984,6z"/>
                    </svg>
                </button>
            </div>
    
    </div>
    

    <div class="m-5 text-gray-700">
        <form @submit.prevent="submit">
            <div>
                <p class="font-bold">
                    Major Final Output <span class="text-red-700">*</span>
                </p>
                <div class="mt-2">
                    <TextAreaInput
                        id="legal-basis"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
            </div>

            <div>
                <p class="font-bold">
                    Critical Management / Operating / Business Systems
                    <span class="text-red-700">*</span>
                </p>
                <div class="mt-2">
                    <TextAreaInput
                        id="legal-basis"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
            </div>

            <div>
                <p class="font-bold">
                    Problems <span class="text-red-700">*</span>
                </p>
                <div class="mt-2">
                    <TextAreaInput
                        id="legal-basis"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
            </div>

            <div>
                <p class="font-bold">
                    Intended Use of ICT <span class="text-red-700">*</span>
                </p>
                <div class="mt-2">
                    <TextAreaInput
                        id="legal-basis"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
            </div>

            <div class="mt-10 flex flex-row justify-end">
                <div class="flex flex-row gap-3">
                    <SecondaryButton>Cancel</SecondaryButton>
                    <PrimaryButton type="submit" class="bg-blue-600">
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
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
    },
    props: ["data", "errors", "title"],
    data() {},
    methods: {},
};
</script>
