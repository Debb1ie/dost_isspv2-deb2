<template>
    <div class="mx-5 pt-5 text-gray-700 bg-white">
        <!-- flash message -->
        <div
            class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert"
            id="successMessage"
            v-if="$page.props.flash.message && show"
            x-data="{shown: false, timeout: null}"
            x-init="clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000);"
        >
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ showMessage.message }}
                    </p>
                </div>
            </div>
        </div>
        <div
            class="bg-red-100 border-t-4 border-red-500 rounded-b text-red-900 px-4 py-3 shadow-md my-3 mx-8"
            role="alert"
            id="deleteMessage"
            v-if="$page.props.flash.delete && show"
            x-data="{shown: false, timeout: null}"
            x-init="clearTimeout(timeout); shown = true; timeout = setTimeout(() => { shown = false }, 2000);"
        >
            <div class="flex">
                <div>
                    <p class="text-sm">
                        {{ showMessage.delete }}
                    </p>
                </div>
            </div>
        </div>
        <!-- modal -->
        <Modal :show="isOpen">
            <div class="border rounded-lg border-gray-500">
                <div>
                    <div class="mb-5">
                        <p
                            class="font-bold bg-white border-2 rounded-t-md text-blue-700 px-5 pt-5 pb-3 flex justify-between"
                        >
                            Strategic Concerns for ICT Use
                            <button @click="closeModal()">
                                <div>
                                    <font-awesome-icon
                                        icon="fa-solid fa-circle-xmark"
                                        class="text-xl rounded-full"
                                    />
                                </div>
                            </button>
                        </p>
                    </div>
                    <i>
                        <p
                            class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5 flex justify-evenly"
                        >
                            Fill-in Instructions:<br />
                            - List each MFO which can be enhanced or facilitated
                            by the adoption of ICT in case the MFO approved by
                            DBM is too broad, please cite the specific product
                            or service under each MFO that can be enhanced or
                            facilitated through ICT. <br />
                            - Describe the actual business operations/activities
                            performed by the organization in relation to Item
                            #1.<br />
                            - Refer to the barriers/obstacles that hinder or
                            cause delay in the performance of the business
                            operations/activities identified in Item #2.<br />
                            - Indicate the intended ICT solution to address the
                            problems cited in Item #3.
                        </p>
                    </i>
                </div>
                <div class="m-5 text-gray-700">
                    <form @submit.prevent="submit">
                        <div class="border-b border-gray-400">
                            <div class="m-5">
                                <p class="font-bold">
                                    Major Final Output
                                    <span class="text-red-700">*</span>
                                </p>
                                <div class="mt-2">
                                    <select
                                        class="w-full bg-gray-200"
                                        id="other_source_fund"
                                        v-model="major"
                                    >
                                        <option
                                            v-for="row in major_final_input"
                                            :key="row.id"
                                            :value="row.majorDescription"
                                        >
                                            {{ row.majorDescription }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- Critical Management / Operating / Business Systems  -->
                            <div class="m-5">
                                <p class="font-bold">
                                    Critical Management / Operating / Business
                                    Systems
                                    <span class="text-red-700">*</span>
                                </p>
                                <div
                                    v-for="(item, index) in critical"
                                    :key="item"
                                    id="critical"
                                    class="mt-2 flex justify-between"
                                >
                                    <input
                                        type="hidden"
                                        id="stratType"
                                        class="form-control"
                                        :value="critical"
                                    />
                                    <TextAreaInput
                                        type="text"
                                        class="critical my-1 block w-full pr-5 bg-gray-100"
                                        required
                                        v-model="item.critical"
                                    />
                                    <button>
                                        <font-awesome-icon
                                            icon="fa-solid fa-circle-plus"
                                            class="bg-green-500 p-1 ml-5 rounded-full"
                                            style="color: #ffffff"
                                            @click="addRow"
                                        />
                                    </button>
                                    <button>
                                        <font-awesome-icon
                                            icon="fa-solid fa-circle-minus"
                                            class="bg-red-500 p-1 ml-1 rounded-full"
                                            style="color: #ffffff"
                                            @click="removeRow1(index)"
                                        />
                                    </button>
                                </div>
                            </div>

                            <!-- problems -->
                            <div class="m-5">
                                <p class="font-bold">
                                    Problems <span class="text-red-700">*</span>
                                </p>
                                <div
                                    v-for="(item, index) in problem"
                                    :key="item"
                                    class="mt-2 flex justify-between"
                                >
                                    <input
                                        type="hidden"
                                        id="stratType"
                                        class="form-control"
                                        :value="problem"
                                    />
                                    <TextAreaInput
                                        type="text"
                                        class="problem my-1 block w-full bg-gray-100"
                                        required
                                        v-model="item.problem"
                                    />
                                    <button>
                                        <font-awesome-icon
                                            icon="fa-solid fa-circle-plus"
                                            class="bg-green-500 p-1 ml-5 rounded-full"
                                            style="color: #ffffff"
                                            @click="addRow2"
                                        />
                                    </button>
                                    <button>
                                        <font-awesome-icon
                                            icon="fa-solid fa-circle-minus"
                                            class="bg-red-500 p-1 ml-1 rounded-full"
                                            style="color: #ffffff"
                                            @click="removeRow2(index)"
                                        />
                                    </button>
                                </div>
                            </div>

                            <!-- intended use of ict -->
                            <div class="m-5">
                                <p class="font-bold">
                                    Intended Use of ICT
                                    <span class="text-red-700">*</span>
                                </p>
                                <div
                                    v-for="(item, index) in intended"
                                    :key="item"
                                    class="mt-2 flex justify-between"
                                >
                                    <input
                                        type="hidden"
                                        id="stratType"
                                        class="form-control"
                                        :value="intended"
                                    />
                                    <TextAreaInput
                                        type="text"
                                        class="intended my-1 block w-full bg-gray-100"
                                        required
                                        v-model="item.intended"
                                    />
                                    <button>
                                        <font-awesome-icon
                                            icon="fa-solid fa-circle-plus"
                                            class="bg-green-500 p-1 ml-5 rounded-full"
                                            style="color: #ffffff"
                                            @click="addRow3"
                                        />
                                    </button>
                                    <button>
                                        <font-awesome-icon
                                            icon="fa-solid fa-circle-minus"
                                            class="bg-red-500 p-1 ml-1 rounded-full"
                                            style="color: #ffffff"
                                            @click="removeRow3(index)"
                                        />
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- modal save and update buttons -->
                        <div class="mt-5 flex flex-row justify-end">
                            <div class="flex flex-row gap-3" v-show="!editMode">
                                <SecondaryButton @click="closeModal()"
                                    >Cancel</SecondaryButton
                                >
                                <PrimaryButton
                                    type="submit"
                                    class="bg-blue-600"
                                    wire:click.prevent="storeMajorInput(); storeCriticalManagement(); storeProblem();storeIntended()"
                                    @click="
                                        save(major, critical, problem, intended)
                                    "
                                >
                                    Save
                                </PrimaryButton>
                            </div>
                            <div class="flex flex-row gap-3" v-show="editMode">
                                <SecondaryButton @click="closeModal()"
                                    >Cancel</SecondaryButton
                                >
                                <PrimaryButton
                                    type="submit"
                                    class="bg-blue-600"
                                    wire:click.prevent="storeMajorInput(); storeCriticalManagement(); storeProblem();storeIntended()"
                                    @click="
                                        update(
                                            major,
                                            critical,
                                            problem,
                                            intended,
                                            updates
                                        )
                                    "
                                >
                                    Update
                                </PrimaryButton>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>

        <!-- add new button -->
        <div class="flex flex-row justify-between p-5">
            <PrimaryButton
                type="submit"
                style="color: none"
                @click="openModal(true)"
            >
                <div class="flex flex-row justify-center items-center gap-2">
                    <font-awesome-icon icon="fa-solid fa-square-plus" />
                    <span>Add New</span>
                </div>
            </PrimaryButton>

            <!-- search bar -->
            <div class="relative text-gray-600">
                <input
                    type="search"
                    name="search"
                    placeholder="Search"
                    class="bg-white h-10 px-5 pr-10 rounded-full text-sm focus:outline-none"
                />
                <button type="submit" class="absolute right-0 top-0 mt-3 mr-4">
                    <svg
                        class="h-4 w-4 fill-current"
                        xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink"
                        version="1.1"
                        id="Capa_1"
                        x="0px"
                        y="0px"
                        viewBox="0 0 56.966 56.966"
                        style="enable-background: new 0 0 56.966 56.966"
                        xml:space="preserve"
                        width="512px"
                        height="512px"
                    >
                        <path
                            d="M55.146,51.887L41.588,37.786c3.486-4.144,5.396-9.358,5.396-14.786c0-12.682-10.318-23-23-23s-23,10.318-23,23  s10.318,23,23,23c4.761,0,9.298-1.436,13.177-4.162l13.661,14.208c0.571,0.593,1.339,0.92,2.162,0.92  c0.779,0,1.518-0.297,2.079-0.837C56.255,54.982,56.293,53.08,55.146,51.887z M23.984,6c9.374,0,17,7.626,17,17s-7.626,17-17,17  s-17-7.626-17-17S14.61,6,23.984,6z"
                        />
                    </svg>
                </button>
            </div>
        </div>

        <!-- table -->
        <table class="table-auto border-2 m-5 w-11/12 border-collapse">
            <thead class="border mx-5 text-white bg-blue-900">
                <tr class="border mx-5 p-3 text-center text-white">
                    <th class="mx-5 p-3 text-white">MAJOR FINAL OUTPUT</th>
                    <th class="mx-5 p-3 text-white">
                        CRITICAL MANAGEMENT/OPERATING/BUSINESS SYSTEMS
                    </th>
                    <th class="mx-5 p-3 text-white">PROBLEMS</th>
                    <th class="mx-5 p-3 text-white">INTENDED USE OF ICT</th>
                    <th class="mx-5 p-3 text-white">ACTION</th>
                </tr>
            </thead>
            <!-- v-for="row in paginatedData"
                        :key="row.id" -->
            <tbody>
                <template v-for="(rows, input) in groupedRows" :key="input">
                    <tr
                        class="border mx-5 py-5 text-left odd:white even:bg-gray-100 hover:bg-gray-200"
                        @click="displayId(rows)"
                    >
                        <td class="px-4 border-gray-300 border-r-2">
                            {{ input }}
                        </td>
                        <td
                            class="px-4 border-gray-300 border-r-2"
                            v-if="hasStratConcernType(rows, 'critical')"
                        >
                            <ul>
                                <li
                                    v-for="row in getRowsByStratConcernType(
                                        rows,
                                        'critical'
                                    )"
                                    :key="row.id"
                                >
                                    <p>{{ row.description }}</p>
                                </li>
                            </ul>
                        </td>
                        <td class="px-4 border-gray-300 border-r-2" v-else>
                            -
                        </td>
                        <td
                            class="px-4 border-gray-300 border-r-2"
                            v-if="hasStratConcernType(rows, 'problem')"
                        >
                            <ul>
                                <li
                                    v-for="row in getRowsByStratConcernType(
                                        rows,
                                        'problem'
                                    )"
                                    :key="row.id"
                                >
                                    <p>&bull;{{ row.description }}</p>
                                </li>
                            </ul>
                        </td>
                        <td class="px-4 border-gray-300 border-r-2" v-else>
                            -
                        </td>
                        <td
                            class="px-4 border-gray-300 border-r-2"
                            v-if="hasStratConcernType(rows, 'intended')"
                        >
                            <ul>
                                <li
                                    v-for="row in getRowsByStratConcernType(
                                        rows,
                                        'intended'
                                    )"
                                    :key="row.id"
                                >
                                    <p>&bull;{{ row.description }}</p>
                                </li>
                            </ul>
                        </td>
                        <td class="px-4" v-else>-</td>
                        <td class="mx-5 px-5 text-left align-text-top">
                            <div
                                class="flex flex-row justify-between p-5 align-text-top"
                            >
                                <button type="button" @click="edit(rows)">
                                    <div
                                        class="flex flex-row items-center gap-2"
                                    >
                                        <font-awesome-icon
                                            icon="fa-solid fa-pen"
                                            class="bg-blue-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"
                                        />
                                    </div>
                                </button>
                                <button type="button" @click="deleteRow(input)">
                                    <div
                                        class="flex flex-row items-center gap-2"
                                    >
                                        <font-awesome-icon
                                            icon="fa-solid fa-trash-can"
                                            class="bg-red-500 p-1 m-2 rounded-full"
                                            style="color: #ffffff"
                                        />
                                    </div>
                                </button>
                            </div>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>

        <div class="mt-6 flex justify-between p-5">
            <p class="text-center ml-6">
                Showing
                {{
                    Math.min(
                        paginatedData.length,
                        pageSize * (currentPage - 1) + 1
                    )
                }}
                to
                {{ Math.min(pageSize * currentPage, paginatedData.length) }} of
                {{ paginatedData.length }} entries
            </p>
            <nav>
                <ul class="pagination">
                    <div class="flex justify-end px-6">
                        <li
                            class="page-item"
                            :class="{ disabled: currentPage === 1 }"
                        >
                            <a
                                class="page-link border border-black p-2 cursor-pointer hover:bg-gray-300"
                                @click="prevPage"
                                >Previous</a
                            >
                        </li>
                        <li
                            class="page-item"
                            v-for="pageNumber in totalPages"
                            :key="pageNumber"
                            :class="{ active: pageNumber === currentPage }"
                        >
                            <a
                                class="page-link bg-blue-600 text-white p-2 border-black border cursor-pointer"
                                @click="changePage(pageNumber)"
                                >{{ pageNumber }}</a
                            >
                        </li>
                        <li
                            class="page-item"
                            :class="{ disabled: currentPage === totalPages }"
                        >
                            <a
                                class="page-link border border-black p-2 cursor-pointer hover:bg-gray-300"
                                @click="nextPage"
                                >Next</a
                            >
                        </li>
                    </div>
                </ul>
            </nav>
        </div>
        <!-- loading screen -->
        <div
            v-if="isLoading == true || isLoading == true"
            class="loading-screen"
        >
            <div class="loadingio-spinner-ellipsis-2by998twmg8">
                <div class="ldio-yzaezf3dcmj">
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { reactive } from "vue";
import InputLabel from "../InputLabel.vue";
import PrimaryButton from "../PrimaryButton.vue";
import SecondaryButton from "../SecondaryButton.vue";
import TextAreaInput from "../TextAreaInput.vue";
import Modal from "../Modal.vue";
import TextInput from "../TextInput.vue";
import axios from "axios";

export default {
    components: {
        InputLabel,
        PrimaryButton,
        SecondaryButton,
        TextAreaInput,
        TextInput,
        Modal,
    },
    props: ["data", "errors", "title"],
    data() {
        return {
            // For Show Message
            show: false,
            // === END === For Show Message
            editMode: false,
            isOpen: false,
            major_final_input: [],
            critical: [],
            problem: [],
            intended: [],
            major: "",
            tableData: [],
            pageSize: 10, // Number of rows per page
            currentPage: 1, // Current page number
            isLoading: false,
            addRow: () => {
                this.critical.push({ critical: "" });
            },
            addRow2: () => {
                this.problem.push({ problem: "" });
            },
            addRow3: () => {
                this.intended.push({ intended: "" });
            },
            removeRow1: (index) => {
                if (this.critical.length > 1) {
                    this.critical.splice(index, 1);
                }
            },
            removeRow2: (index) => {
                if (this.problem.length > 1) {
                    this.problem.splice(index, 1);
                }
            },
            removeRow3: (index) => {
                if (this.intended.length > 1) {
                    this.intended.splice(index, 1);
                }
            },
        };
    },
    beforeMount() {
        this.getStrategicConcerns();
        this.getMajorInput();
    },
    // For Show Message
    watch: {
        "$page.props.flash": {
            handler() {
                this.show = true;
                // this.success = this.$page.props.flash.success
                // this.error = this.$page.props.flash.error
                if (this.timeOut) {
                    clearTimeout(this.timeOut);
                }
                this.hide();
            },
            deep: true,
        },
    },

    // === END === For Show Message
    computed: {
        groupedRows() {
            const grouped = {};
            for (const row of this.tableData) {
                if (!grouped[row.major_final_input]) {
                    grouped[row.major_final_input] = [];
                }
                grouped[row.major_final_input].push(row);
            }
            return grouped;
        },

        totalPages() {
            return Math.ceil(this.tableData.length / this.pageSize);
        },
        paginatedData() {
            const startIndex = (this.currentPage - 1) * this.pageSize;
            const endIndex = startIndex + this.pageSize;
            return this.tableData.slice(startIndex, endIndex);
        },
        // For Show Message
        showMessage() {
            return this.$page.props.flash;
        },
        // === END === For Show Message
    },

    methods: {
        // For Show Message
        showData() {
            this.show = true;
        },
        hide() {
            this.timeOut = setTimeout(() => {
                this.show = false;
            }, 3000);
        },
        // === END === For Show Message
        getMajorInput: function () {
            axios
                .get("http://127.0.0.1:8000/get-major")
                .then((res) => {
                    this.major_final_input = res.data;
                })
                .catch();
        },

        getStrategicConcerns: function () {
            axios
                .get("http://127.0.0.1:8000/get-strategic-concerns")
                .then((res) => {
                    this.tableData = res.data;
                    //console.log(this.tableData);
                    //console.log(res.data);
                })
                .catch();
        },
        hasStratConcernType(rows, type) {
            return rows.some((row) => row.strat_concern_type === type);
        },
        getRowsByStratConcernType(rows, type) {
            return rows.filter((row) => row.strat_concern_type === type);
        },
        reset: function () {
            this.major = {
                major: "",
            };
            this.critical = reactive([{ critical: "" }]);
            this.problem = reactive([{ problem: "" }]);
            this.intended = reactive([{ intended: "" }]);
        },
        openModal: function () {
            this.isOpen = true;
            if (this.editMode == false) {
                this.critical = reactive([{ critical: "" }]);
                this.problem = reactive([{ problem: "" }]);
                this.intended = reactive([{ intended: "" }]);
            }
        },
        editModal: function () {
            this.isOpen = true;
        },
        closeModal: function () {
            this.editMode = false;
            this.isOpen = false;
            this.reset();
        },

        save: function (major, critical, problem, intended) {
            this.isLoading = true;
            const data = {
                major,
                critical,
                problem,
                intended,
            };
            this.$inertia.post("store-stratConcern", data, {
                onSuccess: () => {
                    this.reset();
                    this.editMode = false;
                    this.closeModal();
                    this.getStrategicConcerns();
                    this.isLoading = false;
                },
                onError: (err) => {
                    console.log(err);
                },
            });
            //console.log(data);
            /*axios
                .post("http://127.0.0.1:8000/store-stratConcern", {
                    major,
                    critical,
                    problem,
                    intended,
                })
                .then((res) => {
                    console.log(res);
                    this.reset();
                    this.editMode = false;
                    this.closeModal();
                    this.getStrategicConcerns();
                })
                .catch((err) => {
                    console.log(err);
                });*/
        },

        edit: function (rows) {
            this.major = rows[0].major_final_input;
            this.critical = rows
                .filter((item) => item.strat_concern_type === "critical")
                .map((item) => ({ critical: item.description }));
            this.problem = rows
                .filter((item) => item.strat_concern_type === "problem")
                .map((item) => ({ problem: item.description }));
            this.intended = rows
                .filter((item) => item.strat_concern_type === "intended")
                .map((item) => ({ intended: item.description }));
            this.editMode = true;
            this.openModal(true);
        },

        update: function (major, critical, problem, intended, updates) {
            const data = {
                major: major,
                critical: critical,
                problem: problem,
                intended: intended,
                updates: true,
            };
            this.$inertia.post("store-stratConcern", data, {
                onSuccess: () => {
                    this.reset();
                    this.editMode = false;
                    this.closeModal();
                    this.getStrategicConcerns();
                },
                onError: (err) => {
                    console.log(err);
                },
            });
            console.log(data);
            /*axios
                .post("http://127.0.0.1:8000/store-stratConcern", {
                    major, 
                    critical, 
                    problem, 
                    intended,
                    update,
                })
                .then((res) => {
                    // Handle success
                    
                })
                .catch(error => {
                    // Handle error
                    console.error(error);
            });*/
        },

        deleteRow: function (data) {
            if (!confirm("Are you sure want to remove?")) return;
            var majors = data;
            data = {
                major: majors,
                delete: true,
            };
            this.$inertia.post("store-stratConcern", data, {
                onSuccess: () => {
                    this.reset();
                    this.editMode = false;
                    this.closeModal();
                    this.getStrategicConcerns();
                },
                onError: (err) => {
                    console.log(err);
                },
            });
        },

        displayId: function (data) {
            console.log(data[0].major_final_input);
        },
    },
};
</script>
