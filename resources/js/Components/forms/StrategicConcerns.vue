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
