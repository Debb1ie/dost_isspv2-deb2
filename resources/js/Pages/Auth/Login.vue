<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import AuthenticationCard from "@/Components/AuthenticationCard.vue";
import AuthenticationCardLogo from "@/Components/AuthenticationCardLogo.vue";
import Checkbox from "@/Components/Checkbox.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: "",
    password: "",
    remember: false,
});

const submit = () => {
    form.transform((data) => ({
        ...data,
        remember: form.remember ? "on" : "",
    })).post(route("login"), {
        onFinish: () => form.reset("password"),
    });
};
</script>

<template>
    <Head title="Log in" />
    <div class="w-full flex flex-row h-screen bg-main">
        <div class="md:block w-3/6 bg-gradient-left">
            <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
                <div class="w-full sm:max-w-lg px-6 py-4 bg-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] rounded-login-header flex items-center justify-between">
                    <div class="flex items-center">
                        <img src="/storage/assets/dost_logo.png" style="width: 42px;height: 42px" alt="Logo">
                        <div class="ml-2">
                            <p class="header_t1">REPUBLIC OF THE PHILIPPINES</p>
                            <hr class="border-r-2 border-gray-300 w-full">
                            <p class="header_t2">DEPARTMENT OF SCIENCE AND TECHNOLOGY</p>
                        </div>
                    </div>
                    <div>
                        <img src="/storage/assets/bagong_pilipinas.png" style="width: 43px;height: 42px" alt="Logo">
                    </div>
                </div>
                <div class="w-full sm:max-w-md mt-12 px-6 py-4 bg-white rounded-login-content shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                    <form @submit.prevent="submit">
                        <div class="text-2xl font-bold">
                            <p class="page-title">Sign In</p>
                            <label class="mt-6 lbl_login ml-2">Enter your username and password to sign in</label>
                        </div>
                        <div class="ml-2 mt-6">
                            <InputLabel for="email" class="font-bold" value="Username" />
                            <input
                                id="email"
                                v-model="form.email"
                                type="email"
                                class="mt-2 block w-full rounded-lg"
                                maxlength="50"
                                required
                                autofocus
                                autocomplete="username"
                            />
                            <InputError class="mt-2" :message="form.errors.email" />
                        </div>
                        <div class="mt-6 ml-2">
                            <InputLabel for="password" class="font-bold" value="Password" />
                            <input
                                id="password"
                                v-model="form.password"
                                type="password"
                                class="mt-2 block w-full rounded-lg"
                                maxlength="50"
                                required
                                autocomplete="current-password"
                            />
                            <InputError class="mt-2" :message="form.errors.password" />
                        </div>

                        <div class="block mt-4">
                            <label class="flex items-center">
                                <Checkbox v-model:checked="form.remember" name="remember" />
                                <span class="ml-2 text-sm text-gray-600">Remember me</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <Link
                                v-if="canResetPassword"
                                :href="route('password.request')"
                                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            >
                                Forgot your password?
                            </Link>

                            <PrimaryButton
                                class="ml-4"
                                :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing"
                            >
                                Log in
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="md:block w-3/6 bg-gradient-right relative">
            <div class="w-full flex items-center justify-center h-full">
                <div class="relative">
                    <!-- <img src="/storage/assets/spiral_bg.png" class="absolute inset-x-0 top-0 w-full" style="height: 150%; object-fit: cover; transform: rotate(316deg);" alt="Overlay Image"> -->
                    <img src="/storage/assets/dost_dx.png" style="width: 445px;height: 445px" alt="Logo">
                </div> 
            </div>
        </div>
    </div>
    <!--  -->
</template>
