<template>
    <div class="mx-5 p-5 text-gray-700 bg-white">
        <form @submit.prevent="submit">
            <div>
                <div>
                    <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">
                        ORGANIZATIONAL STRUCTURE
                    </p>
                    <i>
                        <p class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-3.5 px-3.5 flex justify-evenly">
                            Fill-in Instructions:<br>
                            - Indicate the total number of employees including those on part-time or full-time basis, regular, contractual,
                            and casual employees and those assigned to regional/extension, provincial and other offices.
                        </p>
                    </i>
                    <div class ="border-gray-300 border-b-2 border-x-2 mb-6">
                    <div class="flex flex-col bg-white py-6 px-6 text-sm">
                    <div class="mt-1">
                        <span class ="flex flex-row gap-2">Total Number of Employees
                        <span class="text-red-700">*</span></span>
                        <TextAreaInput
                            id="legal-basis"
                            type="number"
                            class="mt-1 mb-3 block w-full bg-gray-100"
                            required
                        /></div>

                    <div class="mt-2">
                        <span class ="flex flex-row gap-2">Organizational Chart
                        <span class="text-red-700">*</span></span>
                        <input type="file" class="mt-1 mb-3 block w-full bg-gray-100 file:text-sm file:bg-blue-900 file:text-white hover:file:bg-blue-600 file:py-1.5 file:px-3.5">
                    </div>
                    </div>
                </div></div>
                
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">
                    IS PLANNER
                </p>
                <i><p class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-3.5 px-3.5">
                            Fill-in Instructions:<br>
                            - Indicate the complete name of the designated IS Planner, their respective plantilla position, e-mail address, and contact number/s.
                    </p>
                </i>
                <div class ="border-gray-300 border-b-2 border-x-2 py-10">
                <div class="grid grid-cols-2 gap-4 place-content-center h-48 bg-white py-6 px-6 text-sm">
                    <div class ="mt-6">
                    <span class ="flex flex-row gap-2">Name of Designated IS Planner
                        <span class="text-red-700">*</span></span>
                        <TextAreaInput
                            id="legal-basis"
                            type="text"
                            class="mt-1 mb-1 block w-full"
                            required
                    /></div>

                <div class="mt-6">
                    <span class="flex flex-row gap-2">
                        <InputLabel
                            for="plt-position"
                            value="Plantilla Position"
                        />
                        <span class="text-red-700">*</span>
                    </span>

                    <TextAreaInput
                        id="plt-position"
                        type="text"
                        class="mt-1 mb-1 block w-full bg-gray-100"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>

                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel for="email" value="Email Address" />
                        <span class="text-red-700">*</span>
                    </span>

                    <TextAreaInput
                        id="email"
                        type="email"
                        class="mt-1 mb-6 block w-full bg-gray-100"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div>

                <div class="mt-2">
                    <span class="flex flex-row gap-2">
                        <InputLabel for="contact" value="Contact Number/s" />
                        <span class="text-red-700">*</span>
                    </span>

                    <TextAreaInput
                        id="contact"
                        type="text"
                        class="mt-1 mb-6 block w-full bg-gray-100"
                        required
                    />
                    <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                </div></div></div>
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
