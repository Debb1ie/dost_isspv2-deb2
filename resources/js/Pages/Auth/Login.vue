<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import { ref } from 'vue';
import axios from 'axios';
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
const showPassword = ref(false);
const submitForm = () => {
    if (form.email && form.password && isValidEmail(form.email)) {
        // const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        //     const formData = form.transform((data) => ({
        //     ...data,
        //     _token: csrfToken  // Include CSRF token if needed
        // }));

        // // Define the URL for the login route
        // const loginUrl = '/login'; // Use the correct URL path for Fortify login

        // // Perform the POST request
        // fetch(loginUrl, {
        //     method: 'POST',
        //     headers: {
        //         'X-CSRF-TOKEN': csrfToken, // Set CSRF token in headers
        //         'Content-Type': 'application/json'
        //     },
        //     body: JSON.stringify(formData)
        // })
        // .then(response => {
        //     if (response.status === 419) {
        //         // Handle session expired
        //         document.getElementById('error_pwd').innerText = "Session expired. Please log in again.";
        //         window.location.href = '/login'; // Optionally redirect to login page
        //     } else {
        //         // Handle other responses
        //         return response.json().then(data => {
        //             if (!response.ok) {
        //                 // Handle different types of errors
        //                 if (response.status === 422) {
        //                     // Validation errors (for example)
        //                     document.getElementById('error_pwd').innerText = data.message || "Invalid Email Address / Password.";
        //                 } else if (response.status === 401) {
        //                     // Unauthorized (for example)
        //                     document.getElementById('error_pwd').innerText = data.message || "Unauthorized. Please check your credentials.";
        //                 } else {
        //                     // Other server errors
        //                     document.getElementById('error_pwd').innerText = data.message || "An unexpected error occurred.";
        //                 }
        //             } else {
        //                 // Handle successful response
        //                 form.reset("password");
        //                 // Optionally redirect on successful login
        //                 window.location.href = '/dashboard'; // Redirect to a different page on success
        //             }
        //         });
        //     }
        // })
        // .catch(error => {
        //     // Handle network or other errors
        //     document.getElementById('error_pwd').innerText = "An unexpected error occurred.";
        // });
        // const formData = {
        //     email: form.email,
        //     password: form.password,
        //     _token: csrfToken
        // };

        // fetch(route('login'), {
        //     method: 'POST',
        //     headers: {
        //         'X-CSRF-TOKEN': csrfToken,
        //         'Content-Type': 'application/json'
        //     },
        //     body: JSON.stringify(formData)
        // })
        // .then(response => {
        //     console.log(response.status);
        //     // if (response.status === 200) {
        //     //     window.location.href = '/dashboard';
        //     // }else if (response.status === 419) {
        //     //     document.getElementById('error_pwd').innerText = "Session expired. Please log in again.";
        //     //     window.location.href = '/login';
        //     // }else {
        //     //     document.getElementById('error_pwd').innerText = "Invalid Email Address / Password.";
        //     // }
        // })
        // .catch(error => {
        //     document.getElementById('error_pwd').innerText = "An unexpected error occurred.";
        // });


        // // Prepare form data
        // const formData = {
        //     ...form,
        //     // remember: remember // Uncomment if remember me functionality is used
        // };

        // // Add CSRF token to the form data or headers
        // // Option 1: Add CSRF token as a form field (if your server expects it this way)
        // formData._token = csrfToken;

        // // Option 2: Set CSRF token in headers (if your form handling system supports headers)
        // const headers = new Headers({
        //     'X-CSRF-TOKEN': csrfToken,
        //     'Content-Type': 'application/json'
        // });

        // fetch(route('login'), {
        //     method: 'POST',
        //     headers: headers,
        //     body: JSON.stringify(formData)
        // })
        // .then(response => {
        //     if (response.status === 419) {
        //         // Handle session expired
        //         document.getElementById('error_pwd').innerText = "Session expired. Please log in again.";
        //         window.location.href = '/login'; // Optionally redirect to login page
        //     } else if (!response.ok) {
        //         // Handle other errors
        //         document.getElementById('error_pwd').innerText = "Invalid Email Address / Password.";
        //     } else {
        //         // Handle successful response
        //         form.reset("password");
        //     }
        // })
        // .catch(error => {
        //     // Handle network or other errors
        //     document.getElementById('error_pwd').innerText = "An unexpected error occurred.";
        // });
        form.transform((data) => ({
            ...data,
            // remember: remember,
        })).post(route("login"), {
            onFinish: (response) => {
                if (response.status === 419) {
                    // Redirect to login page or handle as needed
                    document.getElementById('error_pwd').innerText = "Session expired. Please log in again.";
                    // Optionally redirect to login page
                    window.location.href = '/login';
                }else if(response.onError) {
                    document.getElementById('error_pwd').innerText = "Invalid Email Address / Password.";
                } else {
                    form.reset("password");
                    window.location.href = '/dashboard';
                }
            },
        }); 
    }else{
        // Check validation for email and password fields
        check_val('email');
        check_val('password');
    } 
};

const check_val = (field) => {
    const err = (field == 'email') ? "error_email" : "error_pwd";
    if(!form[field]){
        document.getElementById(err).innerText = "This field is required.";
    }else{
        check_email();
        document.getElementById(err).innerText = "";
    }
};

const check_email = () => {
    if (form.email && !isValidEmail(form.email)) {
        document.getElementById('error_email').innerText = "Please input a valid email address.";
    }
};

const isValidEmail = (email) => {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; // Regular expression for basic email validation
    return regex.test(email);
};

const togglePasswordVisibility = () => {
  showPassword.value = !showPassword.value;
};
</script>
<script>
import { mapActions } from 'vuex';

export default {
    methods: {
        ...mapActions('year', ['updateYears']), 
        ...mapActions('agency', ['updateAgency']), 
    },
    mounted() {
        this.updateYears({ startYear: new Date().getFullYear(), endYear: new Date().getFullYear() });
        //store in local storage
        localStorage.setItem("startYear", new Date().getFullYear());
        localStorage.setItem("endYear", new Date().getFullYear());
        localStorage.setItem("agencyID", 0);
        localStorage.setItem("agencyName", '');
        this.updateAgency(0);
        //localStorage.clear();
    }
}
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
                <div class="mt-14"></div>
                <p class="sys_title">ISSP Integrated System</p>
                <div class="w-full sm:max-w-md mt-16 px-6 py-4 bg-white rounded-login-content shadow-lg custom-box-shadow">
                    <form novalidate @keyup.enter="submitForm">
                        <div class="text-2xl font-bold text-center">
                            <p class="mt-4 login-lbl">Sign In</p>
                            <label class="mt-6 lbl_login ml-2 opacity-50">Enter your email address and password to sign in</label>
                        </div>
                        <div class="ml-2 mt-8 relative">
                            <InputLabel for="email" class="font-bold lbl_login" value="Email Address" />
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4">
                                    <!-- Your additional icon -->
                                    <font-awesome-icon icon="fa-solid fa-envelope" color="#d1d5db" />
                                </span>
                                <input
                                    ref="emailInput"
                                    id="email"
                                    v-model="form.email"
                                    type="email"
                                    class="mt-2 block w-full rounded-xl pl-10"
                                    maxlength="255"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    @input="check_val('email')"
                                    @blur="check_email"
                                />
                            </div>
                            <p id="error_email" class="mt-1 text-red-500 text-sm text-error"></p>
                        </div>
                        <div class="mt-6 ml-2 relative">
                            <InputLabel for="password" class="font-bold lbl_login" value="Password" />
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
                                    class="mt-2 block w-full rounded-xl pr-10 pl-10"
                                    maxlength="50"
                                    required
                                    autocomplete="current-password"
                                    @input="check_val('password')"
                                />
                                <!-- Font Awesome icon with absolute positioning -->
                                <span @click="togglePasswordVisibility" class="absolute inset-y-0 right-0 flex items-center pr-4">
                                    <font-awesome-icon v-if="showPassword" icon="fa-solid fa-eye-slash" color="#278FA6" />
                                    <font-awesome-icon v-else icon="fa-solid fa-eye" color="#278FA6"/>
                                </span>
                            </div>
                            <p id="error_pwd" class="mt-1 text-red-500 text-sm text-error"></p>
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
                                    <span class="lbl_login mt-1 ml-1">Remember me</span>
                                </label>
                                <div class="text-right w-full mt-1">
                                    <Link
                                        v-if="canResetPassword"
                                        :href="route('password.request')"
                                        class="underline text-base txt-login lbl_login hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    >
                                        Forgot Password?
                                    </Link>
                                </div>
                            </div>
                        </div>
                        <div class="flex mt-10 text-center">
                            <button type="button"
                                class="w-full px-7 py-2 lbl_login bg-login mb-6 border border-transparent rounded-lg font-semibold text-white hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center"
                                :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing" @click="submitForm">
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
    