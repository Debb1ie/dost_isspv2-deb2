<template>
    <div class="m-5 text-gray-700">
        <form @submit.prevent="submit">
            <div>
                <div>
                    <p class="font-bold">B.1 Name of Designated IS Planner</p>
                    <TextInput
                        id="legal-basis"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                </div>

                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel
                            for="plt-position"
                            value="Plantilla Position"
                        />
                        <span class="text-red-700">*</span>
                    </span>

                    <TextInput
                        id="plt-position"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>

                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel for="org-unit" value="Organization Unit" />
                        <span class="text-red-700">*</span>
                    </span>

                    <TextInput
                        id="org-unit"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>

                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel for="email" value="Email Address" />
                        <span class="text-red-700">*</span>
                    </span>

                    <TextInput
                        id="email"
                        type="email"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>

                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel for="contact" value="Contact Number/s" />
                        <span class="text-red-700">*</span>
                    </span>

                    <TextInput
                        id="contact"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
            </div>
            <div class="mt-5">
                <p class="font-bold">B.2 Current Annual ICT Budget</p>
                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel
                            for="oth-funds"
                            value="Other Sources of Funds"
                        />
                        <span class="text-red-700">*</span>
                    </span>
                    <TextInput
                        id="oth-funds"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
            </div>
            <div class="mt-5">
                <p class="font-bold">B.3 Organization Structure</p>
                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel
                            for="oth-funds"
                            value="Total Numbers of Employees"
                        />
                        <span class="text-red-700">*</span>
                    </span>
                    <TextInput
                        id="oth-funds"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel
                            for="oth-funds"
                            value="Numbers of Regional/Extension Offices (if any)"
                        />
                        <span class="text-red-700">*</span>
                    </span>
                    <TextInput
                        id="oth-funds"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel
                            for="oth-funds"
                            value="Numbers of Provincial Offices (if any)"
                        />
                        <span class="text-red-700">*</span>
                    </span>
                    <TextInput
                        id="oth-funds"
                        type="text"
                        class="mt-1 block w-full"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>
                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel
                            for="oth-funds"
                            value="Numbers of Other Offices (if any)"
                        />
                        <span class="text-red-700">*</span>
                    </span>
                    <TextInput
                        id="oth-funds"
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

    <div class="m-5 bg-white">

    </div>
</template>

<script>
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import TextInput from "../TextInput.vue";
export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
    },
    props: ["data", "errors", "title"],
    // data() {},
    methods: {},
};
</script>
