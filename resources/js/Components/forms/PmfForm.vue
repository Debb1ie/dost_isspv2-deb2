<template>
    <Modal :show="isOpen">

        <div class="">
            <div>
                <div>
                    <p class="font-bold bg-blue-700 rounded-t-md text-white px-5 pt-5 pb-3 flex justify-between">
                        PERFORMANCE MEASUREMENT FRAMEWORK
                        <button
                            @click="closeModal()">
                            <div>
                                <font-awesome-icon 
                                    icon="fa-solid fa-circle-xmark"
                                    class="text-xl rounded-full"
                                    style="color:#ffffff"
                                />
                            </div>
                        </button>
                    </p>
                    <i>
                            <p
                                class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-5 px-5"
                            >
                                Fill-in Instructions:<br />
                                - Write the name/title of the ICT project to be described.<br />
                                - List specific objectives.<br />
                                - Indication duration of project. <br />
                                - List deliverables (e.g. for issuance, trainings to be conducted,
                                covered ISs and DBs identified in IS strategy, infrastructure, etc.)
                            </p>
                        </i>
                    <div class="m-5 text-gray-700"> 
                        <form @submit.prevent="submit">
                            <div class="">
                                <div class="m-5">
                                    <p class="font-bold">
                                        Hierarchy of Targeted Results <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in hierarchy_targeted"
                                        :key="item">
                                        <TextAreaInput
                                            type="text"
                                            class="hierarchy_targeted my-1 block w-full pr-5 bg-gray-100"
                                            required
                                            v-model="item.hierarchy_targeted"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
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
                                                @click="removeRow(index)"
                                            />
                                        </button>
                                    </div>
                                </div>
                                <div class="m-5">
                                    <p class="font-bold">
                                        Objectively Verifiable Indicators (OVI) <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in ovi"
                                        :key="item">
                                        <TextAreaInput
                                            type="text"
                                            class="ovi my-1 block w-full bg-gray-100"
                                            required
                                            v-model="item.ovi"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                        <button>
                                            <font-awesome-icon
                                                icon="fa-solid fa-circle-plus"
                                                class="bg-green-500 p-1 ml-5 rounded-full"
                                                style="color: #ffffff"
                                                @click="addRow1"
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
                                <div class="m-5">
                                    <p class="font-bold">
                                        Baseline Data <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in baseline_data"
                                        :key="item">
                                        <TextAreaInput
                                            type="text"
                                            class="baseline_data my-1 block w-full bg-gray-100"
                                            required
                                            v-model="item.baseline_data"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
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
                                <div class="m-5">
                                    <p class="font-bold">
                                        Targets <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in targets"
                                        :key="item">
                                        <TextAreaInput
                                            type="text"
                                            class="targets my-1 block w-full bg-gray-100"
                                            required
                                            v-model="item.targets"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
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
                                <div class="m-5">
                                    <p class="font-bold">
                                        Data Collection Method <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in data_collection_method"
                                        :key="item">
                                        <TextAreaInput
                                            type="text"
                                            class="data_collection_method my-1 block w-full bg-gray-100"
                                            required
                                            v-model="item.data_collection_method"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                        <button>
                                            <font-awesome-icon
                                                icon="fa-solid fa-circle-plus"
                                                class="bg-green-500 p-1 ml-5 rounded-full"
                                                style="color: #ffffff"
                                                @click="addRow4"
                                            />
                                        </button>
                                        <button>
                                            <font-awesome-icon
                                                icon="fa-solid fa-circle-minus"
                                                class="bg-red-500 p-1 ml-1 rounded-full"
                                                style="color: #ffffff"
                                                @click="removeRow4(index)"
                                            />
                                        </button>
                                    </div>
                                </div>
                                <div class="m-5">
                                    <p class="font-bold">
                                        Responsibility to Collect Data <span class="text-red-700">*</span>
                                    </p>
                                    <div class="mt-2 flex justify-between" 
                                        v-for="(item, index) in res_collect_data"
                                        :key="item">
                                        <TextAreaInput
                                            type="text"
                                            class="res_collect_data my-1 block w-full bg-gray-100"
                                            required
                                            v-model="item.res_collect_data"
                                        />
                                        <!-- <InputError class="mt-2" :message="form.errors.password" /> -->
                                        <button>
                                            <font-awesome-icon
                                                icon="fa-solid fa-circle-plus"
                                                class="bg-green-500 p-1 ml-5 rounded-full"
                                                style="color: #ffffff"
                                                @click="addRow5"
                                            />
                                        </button>
                                        <button>
                                            <font-awesome-icon
                                                icon="fa-solid fa-circle-minus"
                                                class="bg-red-500 p-1 ml-1 rounded-full"
                                                style="color: #ffffff"
                                                @click="removeRow5(index)"
                                            />
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2 p-5">
                                <div class="flex flex-row gap-3" v-show="!editMode">
                                    <SecondaryButton @click="closeModal()"
                                        >Cancel</SecondaryButton
                                    >
                                    <PrimaryButton
                                        type="submit"
                                        class="bg-blue-600"
                                        wire:click.prevent="storeAgencyDeliverables(); storeCrossAgency(); storeDeliverablesICT(); storeInternalICT(); storeICTStruct()"
                                        @click="save(pmf_id, hierarchy_targeted, ovi, baseline_data, targets, data_collection_method, res_collect_data)"
                                    >
                                        Saves
                                    </PrimaryButton>
                                </div>
                                <div class="flex flex-row gap-3" v-show="editMode">
                                    <SecondaryButton @click="closeModal()"
                                        >Cancel</SecondaryButton
                                    >
                                    <PrimaryButton
                                        type="submit"
                                        class="bg-blue-600"
                                        wire:click.prevent="storeAgencyDeliverables(); storeCrossAgency(); storeDeliverablesICT(); storeInternalICT(); storeICTStruct()"
                                        @click="
                                            update(pmf_id, hierarchy_targeted, ovi, baseline_data, targets, data_collection_method, res_collect_data)
                                        "
                                    >
                                        Update
                                    </PrimaryButton>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>     
    </Modal>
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
    <div class="mx-5 pt-5 pb-5 text-gray-700 bg-white">
        <div class="flex flex-row justify-between p-5">
                    <PrimaryButton type="submit" style="color: none" @click="openModal(true)">
                        <div class="flex flex-row justify-center items-center gap-2">
                            <font-awesome-icon icon="fa-solid fa-square-plus"/>
                            <span>Add New</span>
                        </div>
                    </PrimaryButton>

                    <div class="relative text-gray-600">
                        <input type="search" name="search" placeholder="Search" class="bg-white h-10 px-5 pr-10 rounded-full text-sm focus:outline-none">
                        <button type="submit" class="absolute right-0 top-0 mt-3 mr-4">
                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="Capa_1" x="0px" y="0px" viewBox="0 0 56.966 56.966" style="enable-background:new 0 0 56.966 56.966;" xml:space="preserve" width="512px" height="512px">
                            <path d="M55.146,51.887L41.588,37.786c3.486-4.144,5.396-9.358,5.396-14.786c0-12.682-10.318-23-23-23s-23,10.318-23,23  s10.318,23,23,23c4.761,0,9.298-1.436,13.177-4.162l13.661,14.208c0.571,0.593,1.339,0.92,2.162,0.92  c0.779,0,1.518-0.297,2.079-0.837C56.255,54.982,56.293,53.08,55.146,51.887z M23.984,6c9.374,0,17,7.626,17,17s-7.626,17-17,17  s-17-7.626-17-17S14.61,6,23.984,6z"/>
                        </svg>
                        </button>
                    </div>
                </div>
    
                <table class="table-auto border m-5 border-collapse">
                    <thead class="border mx-5 text-white bg-blue-900">
                        <tr class="border mx-5 p-3 text-left ">
                        <th class="mx-5 p-3 text-left">HIERARCHY OF TARGETED RESULTS</th>
                        <th class="mx-5 p-3 text-left">OBJECTIVELY VERIFIABLE INDICATORS (OVI)</th>
                        <th class="mx-5 p-3 text-left">BASELINE DATA</th>
                        <th class="mx-5 p-3 text-left">TARGETS</th>
                        <th class="mx-5 p-3 text-left">DATA COLLECTION METHODS</th>
                        <th class="mx-5 p-3 text-left">RESPONSIBILITY TO COLLECT DATA</th>
                        <th class="mx-5 p-3 text-left">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="rows in paginatedData" :key="rows.pmf_id" class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200" @click="displayId(rows.pmf_id)" >
                            <td class="mx-5 px-5 text-left align-text-top">{{ rows.hierarchy_targeted }}</td>
                            <td class="mx-5 px-5 pb-5 text-left align-text-top">
                                <p>{{ rows.ovi }}
                                </p>
                            </td>
                            <td class="mx-5 p-5 text-left align-text-top">{{ rows.baseline_data }}</td>
                            <td class="mx-5 px-5 pb-5 text-left align-text-top">
                                {{ rows.targets }}
                            </td>
                            <td class="mx-5 px-5 pb-5 text-left align-text-top">
                                <p>{{ rows.data_collection_method }}
                                </p>
                            </td>
                            <td class="mx-5 px-5 pb-5 text-left align-text-top">
                                <p>{{ rows.res_collect_data }}
                                </p>
                            </td>
                            
                            <td class="mx-5 px-5 text-left">
                                <div class="flex flex-row justify-between p-5 align-text-top">
                                    <button type="button" @click="edit(rows)">
                                        <div class="flex flex-row items-center gap-2">
                                            <font-awesome-icon
                                                icon="fa-solid fa-pen"
                                                class="bg-blue-500 p-1 m-2 rounded-full"
                                                style="color: #ffffff"
                                            />
                                        </div>
                                    </button>
                                    <button type="button" @click="deleteRow(rows)">
                                        <div class="flex flex-row items-center gap-2">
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
            editMode: false,
            isOpen: false,
            tabPage: 0,
            pmf_id: [],
            funding_source: [],
            hierarchy_targeted: [],
            ovi: [],
            baseline_data: [],
            targets: [],
            data_collection_method: [],
            res_collect_data: [],
            tableData: [],
            pageSize: 10,
            currentPage: 1,
            addRow: () => {
                this.hierarchy_targeted.push({hierarchy_targeted:""});
            },
            addRow1: () => {
                this.ovi.push({ovi:""});
            },
            addRow2: () => {
                this.baseline_data.push({baseline_data:""});
            },
            addRow3: () => {
                this.targets.push({targets:""});
            },
            addRow4: () => {
                this.data_collection_method.push({data_collection_method:""});
            },
            addRow5: () => {
                this.res_collect_data.push({res_collect_data:""});
            },
            removeRow: (index) => {
                if(this.hierarchy_targeted.length > 1){
                    this.hierarchy_targeted.splice(index,1);
                }
            },
            removeRow1: (index) => {
                if(this.ovi.length > 1){
                    this.ovi.splice(index,1);
                }
            },
            removeRow2: (index) => {
                if(this.baseline_data.length > 1){
                    this.baseline_data.splice(index,1);
                }
            },
            removeRow3: (index) => {
                if(this.targets.length > 1){
                    this.targets.splice(index,1);
                }
            },
            removeRow4: (index) => {
                if(this.data_collection_method.length > 1){
                    this.data_collection_method.splice(index,1);
                }
            },
            removeRow5: (index) => {
                if(this.res_collect_data.length > 1){
                    this.res_collect_data.splice(index,1);
                }
            },
        }
    },
    beforeMount() {
        this.getPmf();
        this.getFundingSource();
    },
    computed: {
        groupedRows() {
            const grouped = {};
            for (const row of this.tableData) {
                if (!grouped[row.hierarchy_targeted]) {
                    grouped[row.hierarchy_targeted] = [];
                }
                grouped[row.hierarchy_targeted].push(row);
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
    },
    setup(){
        const Newhierarchy_targeted = reactive([{hierarchy_targeted: ""}]);
        const Newovi = reactive([{ovi: ""}]);
        const Newbaseline_data = reactive([{baseline_data: ""}]);
        const Newtargets = reactive([{targets: ""}]);
        const Newdata_collection_method = reactive([{data_collection_method: ""}]);
        const Newres_collect_data = reactive([{res_collect_data: ""}]);
        return {
            Newhierarchy_targeted,
            Newovi,
            Newbaseline_data,
            Newtargets,
            Newdata_collection_method,
            Newres_collect_data,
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
        getPmf: function () {
            axios
                .get("http://127.0.0.1:8000/get-pmf")
                .then((res) => {
                    this.tableData = res.data;
                    //console.log(this.tableData);
                    //console.log(res.data);
                });
        },
        reset: function () {
            this.hierarchy_targeted = reactive([{hierarchy_targeted: ''}]);
            this.ovi = reactive([{ovi: ''}]);
            this.baseline_data = reactive([{baseline_data: ''}]);
            this.targets = reactive([{targets: ''}]);
            this.data_collection_method = reactive([{data_collection_method: ''}]);
            this.res_collect_data = reactive([{res_collect_data: ''}]);
        },
        openModal: function(){
            this.isOpen=true;
            this.editMode = false;
        },
        editModal: function () {
            this.isOpen = true;
        },
        closeModal: function(){
            this.editMode = false;
            this.isOpen = false;
            this.reset();
        },
        save: function (pmf_id, hierarchy_targeted, ovi, baseline_data, targets, data_collection_method, res_collect_data){
            const data = [pmf_id, hierarchy_targeted, ovi, baseline_data, targets, data_collection_method, res_collect_data];
            console.log(data);
            axios
                .post("http://127.0.0.1:8000/store-pmf", {
                    pmf_id,hierarchy_targeted,ovi,baseline_data,targets,data_collection_method,res_collect_data
                })
                .then((res) => {
                    console.log(res);
                    this.reset();
                    this.editMode = false;
                    this.closeModal();
                    this.getPmf();
                })
                .catch((err) => {
                    console.log(err);
                })
                
        },
        edit: function(rows) {
            this.pmf_id = { pmf_id: rows.pmf_id };
            this.hierarchy_targeted = reactive([{hierarchy_targeted: rows.hierarchy_targeted}]);
            this.ovi = reactive([{ovi: rows.ovi}]);
            this.baseline_data = reactive([{baseline_data: rows.baseline_data}]);
            this.targets = reactive([{targets: rows.targets}]);
            this.data_collection_method = reactive([{data_collection_method: rows.data_collection_method}]);
            this.res_collect_data = reactive([{res_collect_data: rows.res_collect_data}]);
            this.editMode = true;
            this.openModal(true);
            console.log(rows.hierarchy_targeted);
        },
        update: function (pmf_id, hierarchy_targeted, ovi, baseline_data, targets, data_collection_method, res_collect_data){
            const data = [pmf_id, hierarchy_targeted, ovi, baseline_data, targets, data_collection_method, res_collect_data];
            console.log(data);
            axios
                .post("http://127.0.0.1:8000/store-pmf", {
                    pmf_id,hierarchy_targeted,ovi,baseline_data,targets,data_collection_method,res_collect_data
                })
                .then((res) => {
                    console.log(res);
                    this.reset();
                    this.editMode = false;
                    this.closeModal();
                    this.getPmf();
                })
                .catch((err) => {
                    console.log(err);
                })
                
        },
        deleteRow: function (data) {
            if (!confirm("Are you sure want to remove?")) return;
            data.delete = true;
            this.$inertia.post("store-pmf", data);
            this.reset();
            this.closeModal();
            this.getPmf();
            console.log(data);
        },
        displayId(data){
            console.log(data);
        }
    },
};
</script>