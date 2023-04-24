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
        <div class="relative mb-4 flex w-full rounded-full items-stretch">
            <input
            type="search"
            class="relative m-0 -mr-0.5 block w-[1px] min-w-0 flex-auto rounded-full border border-solid border-neutral-300 bg-white bg-clip-padding px-3 py-[0.25rem] text-base font-normal leading-[1.6] text-neutral-700 outline-none transition duration-200 ease-in-out focus:z-[3] focus:border-primary focus:text-neutral-700 focus:shadow-[inset_0_0_0_1px_rgb(59,113,202)] focus:outline-none dark:border-neutral-600 dark:text-neutral-200 dark:placeholder:text-neutral-200 dark:focus:border-primary"
            placeholder="Search"
            aria-label="Search"
            aria-describedby="button-addon1" />

            <!--Search button-->
            <button
            class="relative z-[2] flex items-center rounded-r bg-primary px-6 py-2.5 text-xs font-medium uppercase leading-tight text-white shadow-md transition duration-150 ease-in-out hover:bg-primary-700 hover:shadow-lg focus:bg-primary-700 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-primary-800 active:shadow-lg"
            type="button"
            id="button-addon1"
            data-te-ripple-init
            data-te-ripple-color="light">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
                class="h-5 w-5">
                <path
                fill-rule="evenodd"
                d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z"
                clip-rule="evenodd" />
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
