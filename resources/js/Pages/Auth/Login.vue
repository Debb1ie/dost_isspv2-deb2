<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";

defineProps({
    canResetPassword: Boolean,
    status: String,
    label: String,
    checked: Boolean,
});

const form = useForm({
    email: "",
    password: "",
    remember: false
});
const showPassword = false;
const submit = () => {
    form.transform((data) => ({
        ...data,
        remember: form.remember ? "on" : "",
    })).post(route("login"), {
        onFinish: () => form.reset("password"),
    });
};

const togglePasswordVisibility = () => {
      showPassword.value = !showPassword.value;
    };
</script>
<template>
    <Head title="Log in" />
    <div class="w-full flex flex-row h-screen bg-main">
        <div class="md:block w-40 bg-gradient-left">
            <div class="min-h-screen flex flex-col sm:justify-start items-center pt-6 sm:pt-0 bg-gray-100" >
                <div class="w-full sm:max-w-lg px-6 py-4 bg-white rounded-login-header flex items-center justify-between mt-16 shadow-lg custom-box-shadow">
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
                <div class="mt-10"></div>
                <div class="w-full sm:max-w-md mt-16 px-6 py-4 bg-white rounded-login-content shadow-lg custom-box-shadow">
                    <form @submit.prevent="submit">
                        <div class="text-2xl font-bold">
                            <p class="page-title">Sign In</p>
                            <label class="mt-6 lbl_login ml-2 opacity-50">Enter your username and password to sign in.</label>
                        </div>
                        <div class="ml-2 mt-6">
                            <InputLabel for="email" class="font-bold lbl_login" value="Username" />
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
                        <div class="mt-6 ml-2 relative">
                            <InputLabel for="password" class="font-bold lbl_login" value="Password" />
                            <div class="relative">
                            <input
                                id="password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                class="mt-2 block w-full rounded-lg pr-10"  
                                maxlength="50"
                                required
                                autocomplete="current-password"
                            />
                            <span @click="togglePasswordVisibility" class="eye-icon absolute inset-y-0 right-0 flex items-center pr-3">
                                <svg v-if="showPassword" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12s3 3 5 0m-5 0s3-3 5 0M12 5a7 7 0 0 1 7 7 7 7 0 0 1-14 0 7 7 0 0 1 7-7z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                <svg v-else xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18M18 6a9 9 0 0 1-9 9"></path><path d="M1 1h22v22H1z"></path></svg>
                            </span>
                            </div>
                            <InputError class="mt-2" :message="form.errors.password" />
                        </div>
                        <div class="ml-2">
                            <div class="flex items-center justify-between mt-9">
                                <label class="rmb_container w-full">
                                    <input
                                        v-bind="$attrs"
                                        class="input"
                                        type="checkbox"
                                        :checked="checked"
                                        v-model="form.remember" name="remember"
                                        @change="$emit('update:checked', $event.target.checked)"
                                    />
                                    <span class="switch"></span>
                                    <span class="txt-sm mt-1">Remember me</span>
                                </label>
                                <div class="text-right w-full">
                                    <Link
                                        v-if="canResetPassword"
                                        :href="route('password.request')"
                                        class="underline text-sm txt-login hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    >
                                        Forgot your password?
                                    </Link>
                                </div>
                            </div>
                        </div>
                        <div class="flex mt-10 text-center">
                            <button
                                class="w-full px-7 py-2 lbl_login bg-login mb-6 border border-transparent rounded-lg font-semibold text-md text-white tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center"
                                :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing"
                            >
                                Sign in
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="absolute note-footer bottom-2 ml-10">
                <p class="">Copyright 2024 DOST. All rights reserved.</p>
            </div>
        </div>
       
        <div class="md:block w-60 bg-gradient-right relative">
            <div class="w-full h-full">
                <div class="absolute top-0 left-0 w-full flex items-start justify-start mt-12">
                    <img src="/storage/assets/spiral_bg.png" class="h-full" style="max-width: 100%; object-fit: cover;" alt="Overlay Image">
                </div>
                <div class="absolute bottom-0 left-0 w-full flex items-end justify-start mb-12">
                    <img src="/storage/assets/spiral_bg.png" class="h-full" style="max-width: 100%; object-fit: cover;transform: rotate(180deg);" alt="Overlay Image">
                </div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                    <img src="/storage/assets/dost_dx.png" style="max-width: none !important;object-fit: cover;width: 445px;height: 445px" alt="Middle Image">
                </div>
            </div>
        </div>
    </div>
    <!--  -->
</template>
