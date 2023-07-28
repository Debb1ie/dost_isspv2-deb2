<template>
    <AppLayout title="First Login">
        <div class="w-full p-10 h-screen bg-gray-100">
            <div class="w-full md:w-2/5 mx-auto bg-white p-7 shadow-lg rounded">
                <h1 class="font-bold text-2xl">Welcome to DOST ISSP!</h1>
                <form>
                    <div class="mt-7">
                        <span class="flex flex-row gap-2">
                            <label
                                class="block font-medium text-sm text-gray-700"
                            >
                                First Name
                            </label>
                            <span class="text-red-700">*</span>
                        </span>
                        <input
                            type="text"
                            class="mt-1 block w-full border-gray-300 focus:border-blue-700 focus:ring-blue-700 rounded-md shadow-sm"
                            v-model="form.usr_nm_first"
                        />
                        <div v-if="errors.usr_nm_first" class="text-red-500">
                            {{ errors.usr_nm_first }}
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="flex flex-row gap-2">
                            <label
                                class="block font-medium text-sm text-gray-700"
                            >
                                Middle Name
                            </label>
                            <span class="text-red-700">*</span>
                        </span>
                        <input
                            type="text"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            v-model="form.usr_nm_middle"
                        />
                        <div v-if="errors.usr_nm_middle" class="text-red-500">
                            {{ errors.usr_nm_middle }}
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="flex flex-row gap-2">
                            <label
                                class="block font-medium text-sm text-gray-700"
                            >
                                Last Name
                            </label>
                            <span class="text-red-700">*</span>
                        </span>
                        <input
                            type="text"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            v-model="form.usr_nm_last"
                        />

                        <div v-if="errors.usr_nm_last" class="text-red-500">
                            {{ errors.usr_nm_last }}
                        </div>
                    </div>
                    <div class="flex flex-row justify-end mt-10">
                        <button
                            type="button"
                            class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            wire:click.prevent="store()"
                            @click="save(form)"
                        >
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
<script>
import InputLabel from "../Components/InputLabel.vue";
import PrimaryButton from "../Components/PrimaryButton.vue";
import TextInput from "../Components/TextInput.vue";
import AppLayout from "../Layouts/AppLayout.vue";
import SystemLayout from "../Layouts/SystemLayout.vue";
export default {
    components: {
        SystemLayout,
        TextInput,
        AppLayout,
        InputLabel,
        PrimaryButton,
    },
    props: ["data", "errors"],
    data() {
        return {
            form: {
                usr_nm_first: null,
                usr_nm_middle: null,
                usr_nm_last: null,
            },
        };
    },
    // created: function () {},
    created: function () {},
    methods: {
        reset: function () {
            this.form = {
                usr_nm_first: null,
                usr_nm_middle: null,
                usr_nm_last: null,
            };
        },
        save: function (data) {
            this.$inertia.post("/first-login-submit", data, {
                onSuccess: () => {
                    this.reset();
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },
    },
};
</script>
