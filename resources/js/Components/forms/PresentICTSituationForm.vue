<template>
    <!-- flash message -->
    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
        <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert" v-if="$page.props.flash.message">
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ $page.props.flash.message }}
                    </p>
                </div>
            </div>
        </div>
        
        <!-- form -->
        <form @submit.prevent="submit">
            <div class="pt-5 mx-5">

                <!-- title and instruction -->
                <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5">
                    D.1. FRONTLINE SERVICES
                </p>
                <div class="border-2 border-dotted bg-gray-400">
                    <i>
                        <p class="text-justify bg-gray-300 border-gray-500 text-sm px-3.5 py-3.5">
                            Fill-in Instructions: <br />
                            - Briefly describe in narrative form the current
                            level of computerization of the agency in terms of:
                            (1) mission critical/frontline services, (2) office
                            automation, and (3) web presence. Agency should be
                            able to assess the extent of ICT use within the
                            organization, indicate percentage (%) of computer
                            literacy, and computer ratio/density. The narrative
                            description presents the macro view of business
                            operations and ICT situation e.g inter-agency
                            applications, interoperability, standards, etc.
                        </p>
                    </i>
                </div>

                <div v-for="(item, index) in services" :key="item">
                    <div class="flex flex-row border-b-2 border-x-2 pb-8 pt-5 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                        
                        <!-- name of frontline services input -->
                        <div class="grow w-13">
                            <span class="flex flex-row mt-2 mx-5">
                                <InputLabel for="frontlineServices" value="Name of Frontline Services " />
                                <span class="text-red-700"> *</span>
                            </span>

                            <div class="mt-2 mx-5">
                                <TextInput id="frontlineServices" type="text" class="mt-1 block w-full" required
                                    v-model="item.frontlineServices" />
                            </div>
                        </div>

                        <!-- description input -->
                        <div class="w-3/6">
                            <span class="flex flex-row mt-2 mx-5 ml-3">
                                <InputLabel for="description" value="Description " />
                                <span class="text-red-700"> *</span>
                            </span>

                            <div class="flex mt-2 mx-5 ml-3">
                                <TextInput id="description" type="text" class=" mr-3 block w-full" required
                                    v-model="item.description" />

                                <!-- add rows -->
                                <font-awesome-icon icon="fa-solid fa-circle-plus"
                                    class="bg-green-500 p-1 mr-1 mt-2 mb-2 rounded-full" style="color: #ffffff"
                                    @click="addRow(index)" />

                                <!-- delete rows -->
                                <font-awesome-icon icon="fa-solid fa-circle-minus"
                                    class="bg-red-500 p-1 mt-2 mb-2 rounded-full" style="color: #ffffff"
                                    @click="removeRow(index)" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- save button -->
            <div class="flex flex-row justify-end">
                <div class="flex flex-row gap-3 pt-5">
                    <PrimaryButton type="submit" wire:click.prevent="storeFrontlineServices();" @click="
                        save2(services);">
                        Save
                    </PrimaryButton>
                </div>
            </div>
        </form>
    </div>
</template>

<script>
import { reactive } from "vue";
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import TextInput from "../TextInput.vue";
import axios from "axios";

export default {

    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
    },

    props: ["data", "errors", "title"],
    name: "AddRemove",
    setup() {
        const services = reactive([
            {
                frontlineServices: "",
                description: "",
            },
        ]);

        const addRow = () => {
            services.push({ frontlineServices: "", description: "" });
        };
        const removeRow = (index) => {
            if (services.length > 1) {
                services.splice(index, 1);
            }
        };

        return {
            services,
            addRow,
            removeRow,
        };
    },

    data() {
        return {
            form: {
                frontlineServices: "",
                description: "",
            },
        };
    },

    methods: {
        reset2: function () {
            this.services.forEach(item => {
                item.frontlineServices = '';
                item.description = '';
            });
        },

        save2: function (services) {
            axios
                .post("/store-services", { setup: services })
                .then((res) => {
                    console.log(res);
                    this.reset2();
                    this.$page.props.flash.message = "Successfully added!";
                    setTimeout(() => {
                        this.$page.props.flash.message = '';
                    }, 7000);
                })
                .catch((err) => {
                    console.log(err);
                });
        },
    },
};
</script>