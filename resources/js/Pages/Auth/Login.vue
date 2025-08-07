<script>
/**
* System Name: ISSP Integrated System
* Module Name: User Login
*
* Purpose of this file:
* This component handles user authentication. It provides a sign-in form for users
* to enter their email and password. Upon successful login, it clears any previously
* stored filters (year, agency) from local storage and redirects to the dashboard.
*/
import { Head, Link, useForm } from "@inertiajs/vue3";
import { ref, defineComponent, onMounted } from 'vue';
import { useStore } from 'vuex';
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";

// Constants defined as per standards to avoid "magic numbers" and hardcoded strings.
const LOCAL_STORAGE_KEY_START_YR = "startYear";
const LOCAL_STORAGE_KEY_END_YR   = "endYear";
const LOCAL_STORAGE_KEY_AGENCY_ID = "agencyID";
const LOCAL_STORAGE_KEY_AGENCY_NAME = "agencyName";
const DEFAULT_AGENCY_ID = 0;
const DEFAULT_AGENCY_NAME = '';
const REDIRECT_URL_ON_SUCCESS = '/dashboard';

export default defineComponent({
    components: {
        Head,
        Link,
        InputError,
        InputLabel,
    },


    props: {
        canResetPassword: Boolean,
        status: String,
    },


    setup()
    {
        // --- State Management ---
        const objStore = useStore();
        const objForm = useForm({
            email: "",
            password: "",
            remember: false,
        });

        const blnShowPassword = ref(false);


        /**
        * This hook runs when the component is mounted. It resets global state and local
        * storage to ensure a clean slate when a user lands on the login page.
        * Error handling is included for browser storage access.
        */
        onMounted(() => {
            try
            {
                const intCurrentYear = new Date().getFullYear();

                // Reset Vuex store state for year and agency filters
                objStore.dispatch('year/updateYears', { startYear: intCurrentYear, endYear: intCurrentYear });
                objStore.dispatch('agency/updateAgency', DEFAULT_AGENCY_ID);

                // Reset local storage to default values
                localStorage.setItem(LOCAL_STORAGE_KEY_START_YR, intCurrentYear);
                localStorage.setItem(LOCAL_STORAGE_KEY_END_YR, intCurrentYear);
                localStorage.setItem(LOCAL_STORAGE_KEY_AGENCY_ID, DEFAULT_AGENCY_ID);
                localStorage.setItem(LOCAL_STORAGE_KEY_AGENCY_NAME, DEFAULT_AGENCY_NAME);
            }
            catch (objError)
            {
                console.error("Could not access or write to local storage:", objError);
            }
        }); // end onMounted


        /**
        * Handles the login form submission by posting form data to the login route.
        * It redirects to the dashboard on successful authentication.
        */
        const submitLoginForm = () => {
            objForm.post(route("login"), {
                onSuccess: () => {
                    window.location.href = REDIRECT_URL_ON_SUCCESS;
                },
                onFinish: () => {
                    objForm.reset("password")
                },
            });
        }; // end submitLoginForm


        /**
        * Toggles the visibility of the password input field between 'text' and 'password'.
        */
        const togglePasswordVisibility = () => {
            blnShowPassword.value = !blnShowPassword.value;
        }; // end togglePasswordVisibility


        // Expose reactive state and methods to the template
        return { 
            objForm, 
            blnShowPassword, 
            submitLoginForm, 
            togglePasswordVisibility 
        };
    }, // end setup
});
</script>

<template>

    <Head title="Log in" />
    <div class="w-full flex flex-row h-screen bg-main">
        <div class="md:block w-40 bg-gradient-left">
            <div class="min-h-screen flex flex-col sm:justify-start items-center pt-6 sm:pt-0 bg-gray-100">
                <div
                    class="w-full sm:max-w-lg px-6 py-4 bg-white rounded-login-header flex items-center justify-between mt-16 shadow-lg custom-box-shadow">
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
                <div
                    class="w-full sm:max-w-md mt-16 px-6 py-4 bg-white rounded-login-content shadow-lg custom-box-shadow">
                    <form @submit.prevent="submitLoginForm">
                        <div class="text-2xl font-bold text-center">
                            <p class="mt-4 login-lbl">Sign In</p>
                            <label class="mt-6 lbl_login ml-2 opacity-50">Enter your email address and password to sign
                                in</label>
                        </div>
                        <div class="ml-2 mt-8 relative">
                            <InputLabel for="email" class="font-bold lbl_login" value="Email Address" />
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4">
                                    <font-awesome-icon icon="fa-solid fa-envelope" color="#d1d5db" />
                                </span>
                                <input id="email" v-model="objForm.email" type="email"
                                    class="mt-2 block w-full rounded-xl pl-10" required autofocus
                                    autocomplete="username" />
                            </div>
                            <InputError class="mt-2" :message="objForm.errors.email" />
                        </div>
                        <div class="mt-6 ml-2 relative">
                            <InputLabel for="password" class="font-bold lbl_login" value="Password" />
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4">
                                    <font-awesome-icon icon="fa-solid fa-lock" color="#d1d5db" />
                                </span>
                                <input id="password" v-model="objForm.password" :type="blnShowPassword ? 'text' : 'password'"
                                    class="mt-2 block w-full rounded-xl pr-10 pl-10" required
                                    autocomplete="current-password" />
                                <span @click="togglePasswordVisibility"
                                    class="absolute inset-y-0 right-0 flex items-center pr-4 cursor-pointer">
                                    <font-awesome-icon v-if="blnShowPassword" icon="fa-solid fa-eye-slash"
                                        color="#278FA6" />
                                    <font-awesome-icon v-else icon="fa-solid fa-eye" color="#278FA6" />
                                </span>
                            </div>
                            <InputError class="mt-2" :message="objForm.errors.password" />
                        </div>
                        <div class="ml-2">
                            <div class="flex items-center justify-between mt-9">
                                <label class="rmb_container w-full">
                                    <input type="checkbox" class="input" v-model="objForm.remember" name="remember" />
                                    <span class="switch"></span>
                                    <span class="lbl_login mt-1 ml-1">Remember me</span>
                                </label>
                                <div class="text-right w-full mt-1">
                                    <Link v-if="canResetPassword" :href="route('password.request')"
                                        class="underline text-base txt-login lbl_login hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    Forgot Password?
                                    </Link>
                                </div>
                            </div>
                        </div>
                        <div class="flex mt-10 text-center">
                            <button type="submit"
                                class="w-full px-7 py-2 lbl_login bg-login mb-6 border border-transparent rounded-lg font-semibold text-white hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center"
                                :class="{ 'opacity-25': objForm.processing }" :disabled="objForm.processing">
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
                    <img src="/storage/assets/spiral_bg.png" class="h-full" style="max-width: 100%; object-fit: cover;"
                        alt="Overlay Image">
                </div>
                <div class="absolute bottom-0 left-0 w-full flex items-end justify-start mb-12">
                    <img src="/storage/assets/spiral_bg.png" class="h-full"
                        style="max-width: 100%; object-fit: cover;transform: rotate(180deg);" alt="Overlay Image">
                </div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                    <img src="/storage/assets/dost_dx.png"
                        style="max-width: none !important;object-fit: cover;width: 445px;height: 445px"
                        alt="Middle Image">
                </div>
            </div>
        </div>
    </div>
</template>