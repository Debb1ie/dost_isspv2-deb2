<template>
    <div class="mx-5 pb-5 text-gray-700 bg-white">
        <div
            class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert"
            v-bind="$page"
            v-if="$page.props.flash.message"
        >
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ $page.props.flash.message }}
                    </p>
                </div>
            </div>
        </div>
        <form @submit.prevent="submit">
            <!-- <div class="pt-5 mx-5">
                <p
                    class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5"
                >
                    D.1. FRONTLINE SERVICES
                </p>
                <div class="border-2 border-dotted bg-gray-400">
                    <i
                        ><p
                            class="text-justify bg-gray-300 border-gray-500 text-sm px-3.5 py-3.5"
                        >
                            Fill-in Instructions: <br />
                            - Briefly describe in narrative form the current
                            level of computerization of the agency in terms of:
                            (1) mission critical/frontline services, (2) office
                            automation, and (3) web presence. Agency should be
                            able to assess the extent of ICT use within the
                            organization, indicate percentage (%) of computer
                            literacy, and computer ratio/density. The narrative
                            description presents the macro view of business
                            operations and ICT situation e.g. inter-agency
                            applications, interoperability, standards, etc.
                        </p></i
                    >
                </div>
                <div class="flex border-b-2 border-x-2 pb-5 pt-5">
                    <div class="grow w-full">
                        <span class="flex flex-row gap-2 mt-2 mx-5">
                            <InputLabel
                                for="current_annual_budget"
                                value="Current Annual ICT Budjet (Amount(₱))"
                            />
                            <span class="text-red-700">*</span>
                        </span>

                        <div class="mt-2 mx-5">
                            <input
                                id="current_annual_budget"
                                type="number"
                                class="mt-1 block w-full h-10 bg-gray-200"
                                pattern="0-9"
                                required
                                v-model="form.current_annual_budget"
                            />
                            
                        </div>
                    </div>
                    <div class="grow w-full">
                        <span class="flex flex-row gap-2 mt-2 mx-5">
                            <InputLabel
                                for="other_source_fund"
                                value="Other source fund"
                            />
                            <span class="text-red-700">*</span>
                        </span>

                        <div class="mt-2 mx-5">
                            <select
                                class="w-full bg-gray-200"
                                id="other_source_fund"
                                v-model="form.other_source_fund"
                            >
                                <option
                                    v-for="row in funding_source"
                                    :key="row.id"
                                    :value="row.funding_code"
                                >
                                    {{ row.funding_code }}
                                </option>
                            </select>

                           
                        </div>
                    </div>
                </div>
            </div> -->

            <div class="pt-5 mx-5">
                <p
                    class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5"
                >
                    D.1. FRONTLINE SERVICES
                </p>
                <div class="border-2 border-dotted bg-gray-400">
                    <i
                        ><p
                            class="text-justify bg-gray-300 border-gray-500 text-sm px-3.5 py-3.5"
                        >
                            Fill-in Instructions: <br />
                            - Briefly describe in narrative form the current
                            level of computerization of teh agency in terms of:
                            (1) mission critical/frontline services, (2) office
                            automation, and (3) web presence. Agency should be
                            able to assess the extent of ICT use within the
                            organization, indicate percentage (%) of computer
                            literacy, and computer ratio/density. The narrative
                            description presents the macro view of business
                            operations and ICT situation e.g inter-agency
                            applications, interoperability, standards, etc.
                        </p></i
                    >
                </div>

                <div v-for="(item, index) in services" :key="item">
                    <div class="flex flex-row border-b-2 border-x-2 pb-8 pt-5 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)]">
                        <div class="grow w-13">
                            <span class="flex flex-row mt-2 mx-5">
                                <InputLabel
                                    for="frontlineServices"
                                    value="Name of Frontline Services"
                                />
                                <span class="text-red-700">*</span>
                            </span>

                            <div class="mt-2 mx-5">
                                <TextInput
                                    id="legal-basis"
                                    type="text"
                                    class="mt-1 block w-full"
                                    required
                                    v-model="item.frontlineServices"
                                />
                            </div>
                        </div>

                        <div class="w-3/6">
                            <span class="flex flex-row mt-2 mx-5">
                                <InputLabel
                                    for="description"
                                    value="Description"
                                />
                                <span class="text-red-700">*</span>
                            </span>

                            <div class="flex mt-2 mx-5">
                                <TextInput
                                    id="description"
                                    type="text"
                                    class=" block w-full"
                                    required
                                    v-model="item.description"
                                />

                                <font-awesome-icon
                                    icon="fa-solid fa-circle-plus"
                                    class="bg-green-500 p-1 rounded-full ml-3 mt-2 cursor-pointer"
                                    style="color: #ffffff"
                                    @click="addRow(index)"
                                />

                                <font-awesome-icon
                                    icon="fa-solid fa-circle-minus"
                                    class="mx-2  text-2xl rounded-full ml-3 mt-2 cursor-pointer"
                                    @click="removeRow(index)"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-row justify-end">
                <div class="flex flex-row gap-3 pt-5">
                    <SecondaryButton>Cancel</SecondaryButton>
                    <button
                        type="submit"
                        class="inline-flex items-center px-10 py-3 ml-5 mr-10 bg-blue-900 border border-transparent rounded-md font-semibold text-sm text-white capitalize tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                        wire:click.prevent="storePresentICT(); storeFrontlineServices()"
                        @click="
                            save(form);
                            save2(services);
                        "
                    >
                        Save
                    </button>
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
    beforeMount() {
        this.getFundingSource();
    },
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
                current_annual_budget: "",
                other_source_fund: "",
            },
            funding_source: [],
        };
    },

    methods: {
        getFundingSource: function () {
            axios
                .get("http://127.0.0.1:8000/get-funding")
                .then((res) => {
                    this.funding_source = res.data;
                    console.log(this.tableData);
                    console.log(res.data);
                })
                .catch();
        },

        reset: function () {
            this.form = {
                current_annual_budget: null,
                other_source_fund: null,
            };
        },
        save: function (data) {
            axios
                .post("http://127.0.0.1:8000/store-annual", data)
                .then((res) => {
                    console.log(res);
                    this.reset();
                })
                .catch((err) => {
                    console.log(err);
                });
        },

        reset2: function () {
            this.setup = {
                frontlineServices: null,
                description: null,
            };
        },

        save2: function (setup) {
            let test = { setup };
            axios
                .post("/store-services", test)
                .then((res) => {
                    console.log(res);
                    this.reset2();
                })
                .catch((err) => {
                    console.log(err);
                });
        },
    },
};
</script>
