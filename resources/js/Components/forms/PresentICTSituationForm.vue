<template>
    <div class="m-5 text-gray-700">
        <form @submit.prevent="submit">
            <div>
                <p class="font-bold">Present ICT Situation (Strategic Challenges)<span class="text-red-700">*</span></p>
                <div class="mt-2">

                    <TextAreaInput
                        id="legal-basis"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                </div>
            </div>
            <div class="mt-10 flex flex-row justify-end">
                <div class="flex flex-row gap-3">
                    <SecondaryButton>Cancel</SecondaryButton>
                    <PrimaryButton type="submit" class="bg-blue-600"> Save </PrimaryButton>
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
    // data() {},
    methods: {},
};
</script>
