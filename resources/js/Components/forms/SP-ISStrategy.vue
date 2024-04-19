<template>
    <!-- flash message -->
    <div class="mx-5 pt-2 p-5 text-gray-700 bg-white rounded-b-2xl rounded-r-2xl bg-sidebar">
        <form @submit.prevent="submit">
            <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8 "
                role="alert" v-bind="$page" v-if="$page.props.flash.message">
                <div class="flex">
                    <div>
                        <p class="text-sm">
                            {{ $page.props.flash.message }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- IS interface -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <p class="font-bold text-blue text-lg pt-5 pb-1 px-5 ">
                        IS INTERFACE
                    </p>

                    <div class="bg-white text-sm">
                        <i>
                            <p class="py-3 px-5 text-sm py-3 px-3.5 p-3">
                                Present the general design of all ISs showing subsystems, linkages, source of data or
                                information and databases. Use red symbols for ISs that are for development, blue
                                symbols for ISs that are for enhancement, black symbols for ISs that are operational and
                                green symbols for ISs/applications that will be availed from iGovPhil Program and other
                                cross-agency ICT projects.
                            </p>
                        </i>
                        <FileUpload class="bg-transparent overflow-hidden px-5 pb-2" />

                    </div>
                </div>
            </div>


            <!-- proposed information systems -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <div class="flex items-center justify-between">

                        <!-- Text -->
                        <p class="font-bold text-blue text-lg pt-5 pb-1 px-5">
                            PROPOSED INFORMATION SYSTEMS
                        </p>

                        <!-- Button -->
                        <button @click="" class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-xl">
                            <font-awesome-icon icon="fa-solid fa-plus pr" style="color: #ffffff" /> Add New
                        </button>
                    </div>

                    <div class="bg-white text-sm">
                        <div class="flex justify-center py-5 px-5">
                            <!-- table -->
                            <table class="w-full border-2 border-collapse border-gray-300">
                                <thead class="border mx-5 bg-container">
                                    <!-- columns (head) -->
                                    <tr class="border mx-5 p-3 text-white">
                                        <td class="mx-5 py-3 pl-5 text-left text-black border-r-2 border-white"
                                            style="width:  ">
                                            <b>NAME OF IS / SUB-SYSTEM</b>
                                        </td>
                                        <td class="mx-5 py-3 pl-5 text-left text-black border-r-2 border-white"
                                            style="width:  ">
                                            <b>STATUS</b>
                                        </td>
                                        <td class="mx-5 py-3 pl-5 text-left text-black border-r-2 border-white"
                                            style="width: ">
                                            <b>DEV. STRATEGY</b>
                                        </td>
                                        <td class="mx-5 py-3 pl-5 text-left text-black border-r-2 border-white"
                                            style="width:">
                                            <b>SYSTEM OWNER</b>
                                        </td>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td class="bg-white border-2 py-3 px-5 text text-left">
                                            DOST-CO Public Investment Program Information
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">
                                            For Development
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">
                                            In-house
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">
                                            DOST-Central Office Administrative and Legal..
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-white border-2 py-3 px-5 text text-left">
                                            sample
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">

                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">

                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">

                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


            <!-- database required -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <div class="flex items-center justify-between">

                        <!-- Text -->
                        <p class="font-bold text-blue text-lg pt-5 pb-1 px-5">
                            DATABASE REQUIRED
                        </p>

                        <!-- Button -->
                        <button @click="" class="flex-shrink-0 mx-5 px-6 py-2 bg-sidebar text-white rounded-xl">
                            <font-awesome-icon icon="fa-solid fa-plus pr" style="color: #ffffff" /> Add New
                        </button>
                    </div>

                    <div class="bg-white text-sm">
                        <div class="flex justify-center py-5 px-5">
                            <!-- table -->
                            <table class="w-full border-2 border-collapse border-gray-300">
                                <thead class="border mx-5 bg-container">
                                    <!-- columns (head) -->
                                    <tr class="border mx-5 p-3 text-white">
                                        <td class="mx-5 py-3 pl-5 text-left text-black border-r-2 border-white"
                                            style="width:  ">
                                            <b>NAME OF DATABASE</b>
                                        </td>
                                        <td class="mx-5 py-3 pl-5 text-left text-black border-r-2 border-white"
                                            style="width:  ">
                                            <b>IS SERVED</b>
                                        </td>
                                        <td class="mx-5 py-3 pl-5 text-left text-black border-r-2 border-white"
                                            style="width: ">
                                            <b>STATUS</b>
                                        </td>
                                        <td class="mx-5 py-3 pl-5 text-left text-black border-r-2 border-white"
                                            style="width:">
                                            <b>OWNER</b>
                                        </td>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td class="bg-white border-2 py-3 px-5 text text-left">
                                            PIP Database
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">
                                            DOST-CO PIP Information Systen
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">
                                            For Build-up
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">
                                            DOST-Central Office
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="bg-white border-2 py-3 px-5 text text-left">
                                            sample
                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">

                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">

                                        </td>
                                        <td class="py-3 px-5 text-left align-text-top border-2">

                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- network layout -->
            <div class="my-10 mx-5 rounded-2xl shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] bg-white">
                <div class="border-gray-300 border-2 border-x-2 mb-6 rounded-2xl pb-3 overflow-hidden">

                    <!-- shadow inside -->
                    <div class="bg-gradient-to-b from-gray-300 to-transparent h-2 w-full rounded-2xl"></div>

                    <p class="font-bold text-blue text-lg pt-5 pb-1 px-5 ">
                        NETWORK LAYOUT
                    </p>

                    <!-- existing network layout -->
                    <div class="bg-white text-sm px-5 py-5">

                        <strong class="py-3 text-sm">Existing Network Layout </strong>
                        <span class="text-red-700">*</span>

                        <FileUpload class="bg-transparent overflow-hidden" />

                        <p class="text-sm py-3">
                            
                        </p>
                    </div>

                    <!-- textfields -->
                    <div class="grid grid-cols-5 gap-3 place-content-center px-5 text-xs">
                        <!-- num of servers maintained -->
                        <div class="">
                            <span class="flex flex-row gap-2">
                                <InputLabel for="num_servers_maintained" value="No. of Servers Maintained" />
                                <span class="text-red-700">*</span>
                            </span>
                            <TextInput id="num_servers_maintained" type="text" class="mt-1 block w-full"
                                v-model="network.num_servers_maintained" />
                        </div>

                        <!-- num of IS maintained -->
                        <div class="">
                            <span class="flex flex-row gap-2">
                                <InputLabel for="num_IS_maintained" value="No. of IS Maintained" />
                                <span class="text-red-700">*</span>
                            </span>
                            <TextInput id="num_IS_maintained" type="text" class="mt-1 mb-5 block w-full"
                                v-model="network.num_IS_maintained" />
                        </div>

                        <!-- num of externally hosted IS -->
                        <div class="">
                            <span class="flex flex-row gap-2">
                                <InputLabel for="num_externally_hosted_IS" value="No. of Externally Hosted IS" />
                                <span class="text-red-700">*</span>
                            </span>
                            <TextInput id="num_externally_hosted_IS" type="text" class="mt-1 block w-full"
                                v-model="network.num_externally_hosted_IS" />
                        </div>

                        <!-- num of internet connection -->
                        <div class="">
                            <span class="flex flex-row gap-2">
                                <InputLabel for="num_internet_connection" value="No. of Internet Connection" />
                                <span class="text-red-700">*</span>
                            </span>
                            <TextInput id="num_internet_connection" type="text" class="mt-1 mb-5 block w-full"
                                v-model="network.num_internet_connection" />
                        </div>

                        <!-- num of workstations -->
                        <div class="">
                            <span class="flex flex-row gap-2">
                                <InputLabel for="num_workstations" value="No. of Workstations" />
                                <span class="text-red-700">*</span>
                            </span>
                            <TextInput id="num_workstations" type="text" class="mt-1 mb-5 block w-full"
                                v-model="network.num_workstations" />
                        </div>
                    </div>

                    <div v-for="(item, index) in services" :key="item">
                        <div class="bg-white text-sm">
                            <div class="flex justify-left px-5 gap-5 py-5">

                                <!-- isp -->
                                <div class="flex-grow">
                                    <span class="flex flex-row gap-2">
                                        <InputLabel for="isp" value="Internet Service Provider" />
                                        <span class="text-red-700">*</span>
                                    </span>
                                    <TextInput id="internet_service_provider" type="text"
                                        class="border-gray-300 bg-white block w-full"
                                        v-model="item.internet_service_provider" />
                                </div>

                                <!-- internet bandwidth -->
                                <div class="flex-grow">
                                    <span class="flex flex-row gap-2">
                                        <InputLabel for="ib" value="Internet Bandwidth" />
                                        <span class="text-red-700">*</span>
                                    </span>
                                    <TextInput id="internet_bandwidth" type="text"
                                        class="border-gray-300 bg-white block w-full"
                                        v-model="item.internet_bandwidth" />
                                </div>

                                <button>
                                    <font-awesome-icon icon="fa-solid fa-circle-plus" class="mt-6"
                                        style="color: #0B6687" @click="addRow(index)" />
                                </button>
                            </div>
                        </div>
                    </div>


                    <!-- proposed network layout -->
                    <div class="bg-white text-sm px-5 py-5">

                        <strong class="py-3 text-sm">Proposed Network Layout </strong>
                        <span class="text-red-700">*</span>

                        <p class="text-sm py-3">
                            Present the general design of all ISs showing subsystems, linkages, source of data or
                            information and databases. Use red symbols for ISs that are for development, blue
                            symbols for ISs that are for enhancement, black symbols for ISs that are operational and
                            green symbols for ISs/applications that will be availed from iGovPhil Program and other
                            cross-agency ICT projects.
                        </p>

                        <FileUpload class="bg-transparent overflow-hidden" />

                    </div>

                    
                </div>
            </div>

            <div class="flex flex-row justify-end">

                <!-- Cancel button -->
                <button type="button"
                    class="inline-flex items-center px-10 py-3 mb-5 ml-5 mr-2 bg-container border border-transparent rounded-xl font-semibold text-sm text-black capitalize tracking-widest hover:bg-white focus:bg-white active:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    @click="cancel">
                    Cancel
                </button>

                <!-- Save button -->
                <button type="submit"
                    class="inline-flex items-center px-10 py-3 mb-5 ml-5 mr-5 bg-white border border-transparent rounded-xl font-semibold text-sm text-black capitalize tracking-widest hover:bg-teal-100 focus:bg-white active:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    wire:click.prevent="storeOrgStruct(); storeISnetwork()" @click="save(form); save2(network);">
                    Save
                </button>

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
import TextEditor from "../TextEditor.vue";
import FileUpload from "../FileUpload.vue";
import axios from "axios";

export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        TextEditor,
        FileUpload,
    },
    props: ["data", "errors", "title"],
    data() {
        return {
            form: {
                numEmployees: "",
                orgChart: "",
            },
            network: {
                nameIsnetwork: "",
                emailAdd: "",
                plantillaPosition: "",
                contactNum: "",
            },
        };
    },

    setup() {
        const services = reactive([
            {
                status: "",
                calendar: "",

            },
        ]);

        const addRow = () => {
            services.push({ status: "", calendar: "" });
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

    methods: {
        reset: function () {
            this.form = {
                numEmployees: "",
                orgChart: "",
            };
        },
        previewImage: function (e) {
            console.log(e.target.value);
            this.form.orgChart = e.target.files[0];
        },
        save: function (data) {
            let form = new FormData();
            form.append("numEmployees", this.form.numEmployees);
            form.append("orgChart", this.form.orgChart);
            axios
                .post("http://127.0.0.1:8000/store-orgstruct", form)
                .then((res) => {
                    console.log(res);
                    this.reset();
                    this.$page.props.flash.message = "Successfully added!";
                    setTimeout(() => {
                        this.$page.props.flash.message = '';
                    }, 7000);
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        reset2: function () {
            this.network = {
                nameIsnetwork: "",
                emailAdd: "",
                plantillaPosition: "",
                contactNum: "",
                organiUnit: "",
            };
        },

        save2: function (data) {
            axios
                .post("/store-isnetwork", data)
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