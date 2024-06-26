<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import { ref } from 'vue';
import Swal from "sweetalert2";

const props = defineProps({
    email: String,
    token: String,
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const showPassword = ref(false);
const showConfirmPassword = ref(false);

const toggleVisibility = (type) => {
  if (type === 'password') {
    showPassword.value = !showPassword.value;
  } else if (type === 'confirmPassword') {
    showConfirmPassword.value = !showConfirmPassword.value;
  } 
};

const submit = () => {
    form.post(route('password.update'), {
        onSuccess: (response) => {
            form.post(route('login'));
            Swal.fire({
                title: 'Your password has been succesfully reset.',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        },
        onError: (error) => {
            Swal.fire({
                title: 'The email you entered is non-existing or the link has already expired.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            console.error('Password update failed:', error);
        },
    });
};
</script>

<template>
    <Head title="Forgot Password" />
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
                <div class="mt-14"></div>
                <p class="sys_title">ISSP Integrated System</p>
                <div class="w-full sm:max-w-md mt-16 px-6 py-4 bg-white rounded-login-content shadow-lg custom-box-shadow">
                    <form @submit.prevent="submit">
                        <div class="text-2xl font-bold text-center">
                            <p class="mt-4 login-lbl">Reset Password</p>
                            <label class="mt-6 lbl_login ml-2 opacity-50">Set your new password</label>
                        </div>
                        <!-- <div class="ml-2 mt-8 relative">
                            <InputLabel for="email" class="font-bold lbl_login" value="Email Address" />
                            <div class="relative">
                                
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4">
                                    
                                    <font-awesome-icon icon="fa-solid fa-envelope" color="#d1d5db" />
                                </span>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    class="mt-2 block w-full rounded-lg pl-10"
                                    required
                                    autofocus
                                    autocomplete="username"
                                />
                            </div>
                            <InputError class="mt-2" :message="form.errors.email" />
                        </div> -->
                        <div class="mt-6 ml-2 relative">
                            <InputLabel for="password" class="font-bold lbl_login" value="New Password" />
                             <div class="relative">
                                <!-- Font Awesome icon at the beginning -->
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4">
                                    <!-- Your additional icon -->
                                    <font-awesome-icon icon="fa-solid fa-lock" color="#d1d5db" />
                                </span>
                                <input
                                    id="password"
                                    v-model="form.password"
                                    :type="showPassword ? 'text' : 'password'"
                                    class="mt-2 block w-full rounded-lg pl-10"
                                    required
                                    autocomplete="new-password"
                                />
                                <!-- Font Awesome icon with absolute positioning -->
                                <span @click="toggleVisibility('password')" class="absolute inset-y-0 right-0 flex items-center pr-4">
                                    <font-awesome-icon v-if="showPassword" icon="fa-solid fa-eye-slash" color="#278FA6" />
                                    <font-awesome-icon v-else icon="fa-solid fa-eye" color="#278FA6"/>
                                </span>
                            </div>
                            <p id="error_pwd" class="mt-1 text-red-500 text-sm text-error"></p>
                            <InputError class="mt-2" :message="form.errors.password" />
                        </div>
                        <div class="mt-6 ml-2 relative">
                            <InputLabel for="password_confirmation" class="font-bold lbl_login" value="Confirm Password" />
                             <div class="relative">
                                <!-- Font Awesome icon at the beginning -->
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4">
                                    <!-- Your additional icon -->
                                    <font-awesome-icon icon="fa-solid fa-lock" color="#d1d5db" />
                                </span>
                                <input
                                    id="password_confirmation"
                                    v-model="form.password_confirmation"
                                    :type="showConfirmPassword ? 'text' : 'password'"
                                    class="mt-2 block w-full rounded-lg pl-10"
                                    required
                                    autocomplete="new-password"
                                />
                                <!-- Font Awesome icon with absolute positioning -->
                                <span @click="toggleVisibility('confirmPassword')" class="absolute inset-y-0 right-0 flex items-center pr-4">
                                    <font-awesome-icon v-if="showConfirmPassword" icon="fa-solid fa-eye-slash" color="#278FA6" />
                                    <font-awesome-icon v-else icon="fa-solid fa-eye" color="#278FA6"/>
                                </span>
                            </div>
                            <p id="error_pwd" class="mt-1 text-red-500 text-sm text-error"></p>
                            <InputError class="mt-2" :message="form.errors.password" />
                        </div>
                        <div class="flex mt-10 text-center">
                            <button
                                class="w-full px-7 py-2 lbl_login bg-login mb-6 border border-transparent rounded-lg font-semibold text-md text-white hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center"
                                :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing"
                            >
                                Reset Password
                            </button>
                        </div>
                        <div class="mt-4 text-center">
                            <Link
                                :href="route('login')"
                                class="w-full underline text-sm txt-login hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                            >
                                <font-awesome-icon
                                    icon="fa-solid fa-circle-left text-xl"
                                /> Back to Sign In page
                            </Link>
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
</template>
