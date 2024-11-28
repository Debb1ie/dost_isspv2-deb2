<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import { ref } from 'vue';
import Swal from "sweetalert2";

// const props = defineProps({
//     auth_user: Object, 
// });

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const isInvalidPword = ref(true);
const showPassword = ref(false);
const showConfirmPassword = ref(false);
const showCurrentPassword = ref(false);

const toggleVisibility = (type) => {
  if (type === 'password') {
    showPassword.value = !showPassword.value;
  } else if (type === 'confirmPassword') {
    showConfirmPassword.value = !showConfirmPassword.value;
  } else if (type === 'currentPassword') {
    showCurrentPassword.value = !showCurrentPassword.value;
  }
};

const submitForm = () => {
    if(form.current_password && validatePassword(form.password) && form.password == form.password_confirmation) {
        form.put(route('user-password.update'), {
            onSuccess: (response) => {
                Swal.fire({
                    title: 'Password has been successfully updated.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Navigate to the login page
                        form.get(route("login"));
                    }
                });
            },
            onError: (error) => {
                document.getElementById('error_cur_pwd').innerText = "The password you've entered is incorrect. Please try again.";
                console.error('Password update failed:', error);
            },
        });
    }else{
        check_val('current_password');
        check_val('password');
        check_val('password_confirmation');
    }
};

const check_val = (field) => {
    const err = (field == 'password') ? "error_pwd1" : (field == 'password_confirmation') ? "error_pwd2" : "error_cur_pwd";
    if(!form[field]){
        document.getElementById(err).innerText = "This field is required.";
    }else{
        if(field == 'password_confirmation' && form[field] && form[field] != form.password){
            document.getElementById(err).innerText = "Confirm Password does not match.";
        }else if(field == 'password' && form[field]){
            validatePassword(field);
        }else{
            document.getElementById(err).innerText = "";
        }
    }
    console.log(isInvalidPword.value);
};

const validatePassword = (field) => {
    const password = form[field];
    const hasUpperCase = /[A-Z]/.test(password);
    const hasLowerCase = /[a-z]/.test(password);
    const hasNumbers = /\d/.test(password);
    const hasSpecialChars = /[!@#$%^&*(),.?":{}|<>]/.test(password);
    const isValidLength = password.length >= 8;

    // Combine all checks
    const isValidPassword = hasUpperCase && hasLowerCase && hasNumbers && hasSpecialChars && isValidLength;

    // Provide feedback to the user
    // This is a simple example, you might want to update the UI or show messages
    if (!isValidPassword) {
        isInvalidPword.value = true;
        document.getElementById('error_pwd1').innerText = "Password must be strong.";
        return false;
    } else {
        isInvalidPword.value = false;
        document.getElementById('error_pwd1').innerText = "";
        return true;
    }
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
                            <p class="mt-4 login-lbl">Update Password</p>
                            <label class="mt-6 lbl_login ml-2 opacity-50">Set your new password</label>
                        </div>
                        <div class="mt-6 ml-2 relative">
                            <InputLabel for="current_password" class="font-bold lbl_login" value="Current Password" />
                             <div class="relative">
                                <!-- Font Awesome icon at the beginning -->
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4">
                                    <!-- Your additional icon -->
                                    <font-awesome-icon icon="fa-solid fa-lock" color="#d1d5db" />
                                </span>
                                <input
                                    id="current_password"
                                    v-model="form.current_password"
                                    :type="showCurrentPassword ? 'text' : 'password'"
                                    class="mt-2 block w-full rounded-lg pl-10"
                                    required
                                    autocomplete="new-password"
                                    @input="check_val('current_password')"

                                />
                                <!-- Font Awesome icon with absolute positioning -->
                                <span @click="toggleVisibility('currentPassword')" class="absolute inset-y-0 right-0 flex items-center pr-4">
                                    <font-awesome-icon v-if="showCurrentPassword" icon="fa-solid fa-eye-slash" color="#278FA6" />
                                    <font-awesome-icon v-else icon="fa-solid fa-eye" color="#278FA6"/>
                                </span>
                            </div>
                            <p id="error_cur_pwd" class="mt-1 text-red-500 text-sm text-error"></p>
                        </div>
                        <div class="mt-6 ml-2 relative">
                            <InputLabel for="password" class="font-bold lbl_login" value="New Password" />
                             <div class="relative">
                                <!-- Font Awesome icon at the beginning -->
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4">
                                    <!-- Your additional icon -->
                                    <font-awesome-icon icon="fa-solid fa-lock" color="#d1d5db" />
                                </span>
                                <!-- Tippy Tooltip -->
                                <tippy placement="top" interactive="true">
                                    <template #content>
                                        <div v-if="isInvalidPword">
                                            <b>Password Requirements:</b>
                                            <ul class="list-disc list-inside">
                                                <li><b>Length:</b> Your password must be at least 8 characters long.</li>
                                                <li><b>Complexity:</b> Include a mix of uppercase and lowercase letters.</li>
                                                <li><b>Numbers:</b> Use at least one numeric digit (0-9).</li>
                                                <li><b>Special Characters:</b> Include at least one special character (e.g., !, @, #, $, %).</li>
                                                <li><b>Exclusions:</b> Avoid using easily guessable information like your name, username, or common words.</li>
                                            </ul>
                                        </div>
                                        <div v-else>
                                            <font-awesome-icon icon="fa-solid fa-check-circle" color="#64c76d" /><b> Password is strong and valid.</b>
                                        </div>
                                    </template>
                                    <!-- Input Field -->
                                    <input
                                        ref="passwordInput"
                                        id="password"
                                        v-model="form.password"
                                        :type="showPassword ? 'text' : 'password'"
                                        class="mt-2 block w-full rounded-lg pl-10"
                                        required
                                        autocomplete="new-password"
                                        @input="check_val('password')"
                                        name="password"
                                    />
                                </tippy>
                                <!-- Font Awesome icon with absolute positioning -->
                                <span @click="toggleVisibility('password')" class="absolute inset-y-0 right-0 flex items-center pr-4">
                                    <font-awesome-icon v-if="showPassword" icon="fa-solid fa-eye-slash" color="#278FA6" />
                                    <font-awesome-icon v-else icon="fa-solid fa-eye" color="#278FA6"/>
                                </span>
                            </div>
                            <p id="error_pwd1" class="mt-1 text-red-500 text-sm text-error"></p>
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
                                    @input="check_val('password_confirmation')"
                                />
                                <!-- Font Awesome icon with absolute positioning -->
                                <span @click="toggleVisibility('confirmPassword')" class="absolute inset-y-0 right-0 flex items-center pr-4">
                                    <font-awesome-icon v-if="showConfirmPassword" icon="fa-solid fa-eye-slash" color="#278FA6" />
                                    <font-awesome-icon v-else icon="fa-solid fa-eye" color="#278FA6"/>
                                </span>
                            </div>
                            <p id="error_pwd2" class="mt-1 text-red-500 text-sm text-error"></p>
                        </div>
                        <div class="flex mt-10 text-center">
                            <button type="button"
                                class="w-full px-7 py-2 lbl_login bg-login mb-6 border border-transparent rounded-lg font-semibold text-md text-white hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center"
                                :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing" @click="submitForm"
                            >
                                Update Password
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
<script>
    import { Tippy } from 'vue-tippy'
    import 'tippy.js/dist/tippy.css'

    export default {
    components: [Tippy],
    }
</script>
