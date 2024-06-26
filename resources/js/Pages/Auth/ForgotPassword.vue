<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Swal from "sweetalert2";

defineProps({
    status: String,
});

const form = useForm({
    email: 'required|email',
});

// Simple email validation function
const isValidEmail = (email) => {
    const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@(([^<>()[\]\.,;:\s@"]+\.)+[^<>()[\]\.,;:\s@"]{2,})$/i;
    return re.test(String(email).toLowerCase());
};

const submitForm = () => {
    if(form.email && isValidEmail(form.email)) {
        document.getElementById('error_email').innerText = "";
        form.post(route('password.email'), {
            onSuccess: (response) => {
                Swal.fire({
                    title: "Reset password link sent successfully.",
                    text: "Please see your email for further instructions.",
                    icon: "success"
                }).then(() => {
                    form.post(route('login'));  
                });
            },
            onError: (error) => {
                console.error('Email sending failed:', error);
                document.getElementById('error_email').innerText = "The email address you entered is not associated with any account. Please check the email address and try again.";
            },
        });
    }else{
       validateEmail();
    }
    
};
const validateEmail = () => {
    if (!form.email) {
        document.getElementById('error_email').innerText = "This field is required.";
    } else {
        // Clear previous error message
        document.getElementById('error_email').innerText = "";
        // Validate email format
        if (!isValidEmail(form.email)) {
            document.getElementById('error_email').innerText = "Please input a valid email address.";
        }
    }
};
const isValidEmail = (email) => {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Regular expression for basic email validation
    return regex.test(email);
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
                    <form novalidate @keyup.enter="submitForm">
                        <div class="text-2xl font-bold text-center">
                            <p class="mt-4 login-lbl">Forgot Password?</p>
                            <label class="mt-6 lbl_login ml-2 opacity-50">Enter the email address associated with your account</label>
                        </div>
                        <div class="ml-2 mt-8 relative">
                            <InputLabel for="email" class="font-bold lbl_login" value="Email Address" />
                            <div class="relative">
                                <!-- Font Awesome icon at the beginning -->
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4">
                                    <!-- Your additional icon -->
                                    <font-awesome-icon icon="fa-solid fa-envelope" color="#d1d5db" />
                                </span>
                                <input
                                    id="email"
                                    v-model="form.email"
                                    type="text"
                                    class="mt-2 block w-full rounded-lg pl-10"
                                    autofocus
                                    autocomplete="username"
                                    @input="validateEmail()"
                                />
                            </div>
                            <p id="error_email" class="mt-1 text-red-500 text-sm text-error"></p>
                        </div>
                        <div class="flex mt-10 text-center">
                            <button type="button"
                                class="w-full px-7 py-2 lbl_login bg-login mb-6 border border-transparent rounded-lg font-semibold text-md text-white hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center"
                                :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing" @click="submitForm"
                            >
                                Send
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
