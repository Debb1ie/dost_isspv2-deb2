<template>
    <div class="m-5 text-gray-700">
        <form @submit.prevent="submit">
            <div>
                <p class="font-bold">A.1 Mandate</p>
                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel for="legal-basis" value="Legal Basis" />
                        <span class="text-red-700">*</span>
                    </span>

                    <TextAreaInput
                        id="legal-basis"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel for="function" value="Functions" />
                        <span class="text-red-700">*</span>
                    </span>

                    <TextAreaInput
                        id="function"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
            </div>
            <div class="mt-5">
                <p class="font-bold">A.2 Vision Statement</p>
                <div class="mt-2">
                    <TextAreaInput
                        id="vsn_statement"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
            </div>
            <div class="mt-5">
                <p class="font-bold">A.3 Mission Statement</p>
                <div class="mt-2">
                    <TextAreaInput
                        id="msn-statement"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
            </div>
            <div class="mt-5">
                <p class="font-bold">A.4 Major Final Outputs</p>
                <div class="mt-2">
                    <TextAreaInput
                        id="mjr-final-output"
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
                    <PrimaryButton type="submit"> Save </PrimaryButton>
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
