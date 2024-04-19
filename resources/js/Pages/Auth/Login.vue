<script setup>
import { Head, Link, useForm, defineProps } from "@inertiajs/vue3";
import Checkbox from "@/Components/Checkbox.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import ToggleButton from 'vue-js-toggle-button';

const props = defineProps({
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
                <ToggleButton @change="onChangeEventHandler"/>
                <div class="w-full sm:max-w-md mt-16 px-6 py-4 bg-white rounded-login-content shadow-lg custom-box-shadow">
                    <form @submit.prevent="submit">
                        <div class="text-2xl font-bold">
                            <p class="page-title">Sign In</p>
                            <label class="mt-6 lbl_login ml-2 opacity-50">Enter your username and password to sign in</label>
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
                        <div class="mt-6 ml-2">
                            <InputLabel for="password" class="font-bold lbl_login" value="Password" />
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
                            <toggle-button @change="onChangeEventHandler"/>
                                <toggle-button v-model="myDataVariable"/>
                                
                                <toggle-button :value="false"
                                            color="#82C7EB"
                                            :sync="true"
                                            :labels="true"/>
                                
                                <toggle-button :value="true"
                                            :labels="{checked: 'Foo', unchecked: 'Bar'}"/>
                            <label class="flex items-center">
                                <!-- <Checkbox v-model:checked="form.remember" name="remember" /> -->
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
