<template>
    <div class="mx-5 p-5 text-gray-700 bg-white">

        <!-- instructions -->
        <p class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-3.5 px-3.5">
            Fill-in Instructions:<br />
            <br />
            - Specify the ICT equipment to be deployed.<br />
            - Indicate the location where the ICT equipment will be deployed.<br />
            - Specify the number of units to be deployed corresponding the year
            you intent to develop the proposed ICT Projects, IS, sub-systems or
            modules.<br />
            - Include continuining costs of existing operational
            applications/information systems/databases.<br />
            - Indicate the physical targets and corresponding estimated cost
            needed for each budget item.
        </p>

        <!-- dropdown -->
        <div class="py-5">
            <select class="rounded-full p-3 text-white bg-blue-900 flex justify-start w-60">
                <option class="text-white" option:bg-white>
                    INTERNAL ICT PROJECT
                </option>
            </select>
        </div>


        <!-- ICT EQUIPMENT -->
        <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3">
            ICT EQUIPMENT
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table class="table-auto border border-collapse text-sm ml-3 rounded-t-md">
                    <!-- Column Headings -->
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th rowspan="2" scope="col" class="border-r-2 border-white text-center px-10">
                                OFFICE
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-10">
                                ITEM
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                UNIT COST
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                CO/MODE
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2024
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>

                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>

                    <!-- column body -->
                    <tbody>
                        <tr v-for="(item, index) in internal_ict" :key="item">

                            <!-- office -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Office 1</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <!-- item -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Item 1</option>
                                </select>
                            </td>

                            <!-- unit cost -->
                            <td class="text-center">
                                <input type="number" min="0"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.unit_cost_ictEquipment"
                                    @input="calculateTotalCost_ictEquipment(item)" />
                            </td>

                            <!-- co/mode -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white" />
                            </td>

                            <!-- ====YEAR 1====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty_ictEquipment" @input="calculateTotalCost_ictEquipment(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost_ictEquipment" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear1_ictEquipment" />

                            </td>

                            <!-- ====YEAR 2====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty2_ictEquipment" @input="calculateTotalCost_ictEquipment(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost2_ictEquipment" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear2_ictEquipment" />
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon icon="fa-solid fa-circle-plus" class="bg-green-500 p-1 rounded-full"
                            @click="addRowICT" style="color: #ffffff" />
                    </button>
                    <!-- <button class="pl-1">
                        <font-awesome-icon
                            icon="fa-solid fa-circle-minus"
                            class="bg-red-500 p-1 rounded-full"
                            style="color: #ffffff"
                            @click="removeRow(index)"
                        />
                    </button> -->
                </div>
            </div>

            <!-- TOTAL for ICT equipment -->
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ {{ total_ictEquipment.toFixed(2) }}
            </div>
        </div>

        <!-- ====================================== -->

        <!-- Printing EQUIPMENT -->
        <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3">
            PRINTING EQUIPMENT
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table class="table-auto border border-collapse text-sm ml-3 rounded-t-md">
                    <!-- Column Headings -->
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th rowspan="2" scope="col" class="border-r-2 border-white text-center px-10">
                                OFFICE
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-10">
                                ITEM
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                UNIT COST
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                CO/MODE
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2024
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>

                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>

                    <!-- column body -->
                    <tbody>
                        <tr v-for="(item, index) in internal_print" :key="item">

                            <!-- office -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Office 1</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <!-- item -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Item 1</option>
                                </select>
                            </td>

                            <!-- unit cost -->
                            <td class="text-center">
                                <input type="number" min="0"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.unit_cost_printEquipment"
                                    @input="calculateTotalCost_printEquipment(item)" />
                            </td>

                            <!-- co/mode -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white" />
                            </td>

                            <!-- ====YEAR 1====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty_printEquipment"
                                    @input="calculateTotalCost_printEquipment(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost_printEquipment" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear1_printEquipment" />

                            </td>

                            <!-- ====YEAR 2====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty2_printEquipment"
                                    @input="calculateTotalCost_printEquipment(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost2_printEquipment" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear2_printEquipment" />
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon icon="fa-solid fa-circle-plus" class="bg-green-500 p-1 rounded-full"
                            @click="addRowPrnt" style="color: #ffffff" />
                    </button>
                    <!-- <button class="pl-1">
                        <font-awesome-icon
                            icon="fa-solid fa-circle-minus"
                            class="bg-red-500 p-1 rounded-full"
                            style="color: #ffffff"
                            @click="removeRow(index)"
                        />
                    </button> -->
                </div>
            </div>

            <!-- TOTAL for Print equipment -->
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ {{ total_printEquipment.toFixed(2) }}
            </div>
        </div>

        <!-- ====================================== -->

        <!-- COMMUNICATION EQUIPMENT -->
        <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3">
            COMMUNICATION EQUIPMENT
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table class="table-auto border border-collapse text-sm ml-3 rounded-t-md">
                    <!-- Column Headings -->
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th rowspan="2" scope="col" class="border-r-2 border-white text-center px-10">
                                OFFICE
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-10">
                                ITEM
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                UNIT COST
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                CO/MODE
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2024
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>

                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>

                    <!-- column body -->
                    <tbody>
                        <tr v-for="(item, index) in internal_comm" :key="index">

                            <!-- office -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Office 1</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <!-- item -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Item 1</option>
                                </select>
                            </td>

                            <!-- unit cost -->
                            <td class="text-center">
                                <input type="number" min="0"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.unit_cost_communication"
                                    @input="calculateTotalCost_communication(item)" />
                            </td>

                            <!-- co/mode -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white" />
                            </td>

                            <!-- ====YEAR 1====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty_communication" @input="calculateTotalCost_communication(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost_communication" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear1_communication" />

                            </td>

                            <!-- ====YEAR 2====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty2_communication" @input="calculateTotalCost_communication(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost2_communication" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear2_communication" />
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon icon="fa-solid fa-circle-plus" class="bg-green-500 p-1 rounded-full"
                            @click="addRowComm" style="color: #ffffff" />
                    </button>
                    <!-- <button class="pl-1">
                <font-awesome-icon
                    icon="fa-solid fa-circle-minus"
                    class="bg-red-500 p-1 rounded-full"
                    style="color: #ffffff"
                    @click="removeRow(index)"
                />
            </button> -->
                </div>
            </div>

            <!-- TOTAL for Communication equipment -->
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ {{ total_communication.toFixed(2) }}
            </div>
        </div>

        <!-- ====================================== -->

        <!-- ICT Software -->
        <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3">
            ICT SOFTWARE
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table class="table-auto border border-collapse text-sm ml-3 rounded-t-md">
                    <!-- Column Headings -->
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th rowspan="2" scope="col" class="border-r-2 border-white text-center px-10">
                                OFFICE
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-10">
                                ITEM
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                UNIT COST
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                CO/MODE
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2024
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>

                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>

                    <!-- column body -->
                    <tbody>
                        <tr v-for="(item, index) in internal_ict_soft" :key="item">

                            <!-- office -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Office 1</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <!-- item -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Item 1</option>
                                </select>
                            </td>

                            <!-- unit cost -->
                            <td class="text-center">
                                <input type="number" min="0"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.unit_cost_ictSoftware"
                                    @input="calculateTotalCost_ictSoftware(item)" />
                            </td>

                            <!-- co/mode -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white" />
                            </td>

                            <!-- ====YEAR 1====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty_ictSoftware" @input="calculateTotalCost_ictSoftware(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost_ictSoftware" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear1_ictSoftware" />

                            </td>

                            <!-- ====YEAR 2====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty2_ictSoftware" @input="calculateTotalCost_ictSoftware(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost2_ictSoftware" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear2_ictSoftware" />
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon icon="fa-solid fa-circle-plus" class="bg-green-500 p-1 rounded-full"
                            @click="addRowICTSoft" style="color: #ffffff" />
                    </button>
                    <!-- <button class="pl-1">
                <font-awesome-icon
                    icon="fa-solid fa-circle-minus"
                    class="bg-red-500 p-1 rounded-full"
                    style="color: #ffffff"
                    @click="removeRow(index)"
                />
            </button> -->
                </div>
            </div>

            <!-- TOTAL for ICT Software -->
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ {{ total_ictSoftware.toFixed(2) }}
            </div>
        </div>


        <!-- ICT EQUIPMENT SEMI-EXPENDABLE -->
        <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3">
            ICT EQUIPMENT (SEMI-EXPENDABLE)
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table class="table-auto border border-collapse text-sm ml-3 rounded-t-md">
                    <!-- Column Headings -->
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th rowspan="2" scope="col" class="border-r-2 border-white text-center px-10">
                                OFFICE
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-10">
                                ITEM
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                UNIT COST
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                CO/MODE
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2024
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>

                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>

                    <!-- column body -->
                    <tbody>
                        <tr v-for="(item, index) in internal_ict_equip_semi" :key="item">

                            <!-- office -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Office 1</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <!-- item -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Item 1</option>
                                </select>
                            </td>

                            <!-- unit cost -->
                            <td class="text-center">
                                <input type="number" min="0"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.unit_cost_semiExpendable"
                                    @input="calculateTotalCost_semiExpendable(item)" />
                            </td>

                            <!-- co/mode -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white" />
                            </td>

                            <!-- ====YEAR 1====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty_semiExpendable"
                                    @input="calculateTotalCost_semiExpendable(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost_semiExpendable" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear1_semiExpendable" />

                            </td>

                            <!-- ====YEAR 2====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty2_semiExpendable"
                                    @input="calculateTotalCost_semiExpendable(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost2_semiExpendable" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear2_semiExpendable" />
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon icon="fa-solid fa-circle-plus" class="bg-green-500 p-1 rounded-full"
                            @click="addRowEquiSemi" style="color: #ffffff" />
                    </button>
                    <!-- <button class="pl-1">
                <font-awesome-icon
                    icon="fa-solid fa-circle-minus"
                    class="bg-red-500 p-1 rounded-full"
                    style="color: #ffffff"
                    @click="removeRow(index)"
                />
            </button> -->
                </div>
            </div>

            <!-- TOTAL for ICT Equipment Semi-Expendable -->
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ {{ total_semiExpendable.toFixed(2) }}
            </div>
        </div>

        <!-- ICT SOFTWARE SUBSCRIPTION -->
        <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3">
            ICT SOFTWARE SUBSCRIPTION
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table class="table-auto border border-collapse text-sm ml-3 rounded-t-md">
                    <!-- Column Headings -->
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th rowspan="2" scope="col" class="border-r-2 border-white text-center px-10">
                                OFFICE
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-10">
                                ITEM
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                UNIT COST
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                CO/MODE
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2024
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>

                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>

                    <!-- column body -->
                    <tbody>
                        <tr v-for="(item, index) in internal_soft_sub" :key="item">

                            <!-- office -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Office 1</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <!-- item -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Item 1</option>
                                </select>
                            </td>

                            <!-- unit cost -->
                            <td class="text-center">
                                <input type="number" min="0"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.unit_cost_softwareSubscription"
                                    @input="calculateTotalCost_softwareSubscription(item)" />
                            </td>

                            <!-- co/mode -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white" />
                            </td>

                            <!-- ====YEAR 1====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty_softwareSubscription"
                                    @input="calculateTotalCost_softwareSubscription(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost_softwareSubscription" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear1_softwareSubscription" />

                            </td>

                            <!-- ====YEAR 2====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty2_softwareSubscription"
                                    @input="calculateTotalCost_softwareSubscription(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost2_softwareSubscription" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear2_softwareSubscription" />
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon icon="fa-solid fa-circle-plus" class="bg-green-500 p-1 rounded-full"
                            @click="addRowSoftSub" style="color: #ffffff" />
                    </button>
                    <!-- <button class="pl-1">
                <font-awesome-icon
                    icon="fa-solid fa-circle-minus"
                    class="bg-red-500 p-1 rounded-full"
                    style="color: #ffffff"
                    @click="removeRow(index)"
                />
            </button> -->
                </div>
            </div>

            <!-- TOTAL for ICT Software Subscription -->
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ {{ total_softwareSubscription.toFixed(2) }}
            </div>
        </div>

        <!-- INTERNET SUBSCRIPTION -->
        <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3">
            ICT SUBSCRIPTION (INTERNET SUBSCRIPTION)
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table class="table-auto border border-collapse text-sm ml-3 rounded-t-md">
                    <!-- Column Headings -->
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th rowspan="2" scope="col" class="border-r-2 border-white text-center px-10">
                                OFFICE
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-10">
                                ITEM
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                UNIT COST
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                CO/MODE
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2024
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>

                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>

                    <!-- column body -->
                    <tbody>
                        <tr v-for="(item, index) in internal_sub_inter" :key="item">

                            <!-- office -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Office 1</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <!-- item -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Item 1</option>
                                </select>
                            </td>

                            <!-- unit cost -->
                            <td class="text-center">
                                <input type="number" min="0"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.unit_cost_internetSubscription"
                                    @input="calculateTotalCost_internetSubscription(item)" />
                            </td>

                            <!-- co/mode -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white" />
                            </td>

                            <!-- ====YEAR 1====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty_internetSubscription"
                                    @input="calculateTotalCost_internetSubscription(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost_internetSubscription" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear1_internetSubscription" />

                            </td>

                            <!-- ====YEAR 2====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty2_internetSubscription"
                                    @input="calculateTotalCost_internetSubscription(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost2_internetSubscription" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear2_internetSubscription" />
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon icon="fa-solid fa-circle-plus" class="bg-green-500 p-1 rounded-full"
                            @click="addRowSubInter" style="color: #ffffff" />
                    </button>
                    <!-- <button class="pl-1">
                <font-awesome-icon
                    icon="fa-solid fa-circle-minus"
                    class="bg-red-500 p-1 rounded-full"
                    style="color: #ffffff"
                    @click="removeRow(index)"
                />
            </button> -->
                </div>
            </div>

            <!-- TOTAL for Internet Subscription -->
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ {{ total_internetSubscription.toFixed(2) }}
            </div>
        </div>


        <!-- ICT SUPPLIES AND MATERIALS -->
        <p class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3">
            ICT SUPPLIES AND MATERIALS
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table class="table-auto border border-collapse text-sm ml-3 rounded-t-md">
                    <!-- Column Headings -->
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th rowspan="2" scope="col" class="border-r-2 border-white text-center px-10">
                                OFFICE
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-10">
                                ITEM
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                UNIT COST
                            </th>
                            <th rowspan="2" scope="col" class="border-r-2 border-white px-3">
                                CO/MODE
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2024
                            </th>
                            <th colspan="3" scope="colgroup" class="border-r-2 border-white">
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>

                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                QUANTITY
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                TOTAL COST
                            </th>
                            <th scope="col" class="border-r-2 border-white px-3 text-xs">
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>

                    <!-- column body -->
                    <tbody>
                        <tr v-for="(item, index) in internal_supp_mater" :key="item">

                            <!-- office -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Office 1</option>
                                </select>
                            </td>

                            <!-- item -->
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white">
                                    <option></option>
                                    <option>Item 1</option>
                                </select>
                            </td>

                            <!-- unit cost -->
                            <td class="text-center">
                                <input type="number" min="0"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.unit_cost_ictSupplies"
                                    @input="calculateTotalCost_ictSupplies(item)" />
                            </td>

                            <!-- co/mode -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white" />
                            </td>

                            <!-- ====YEAR 1====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty_ictSupplies" @input="calculateTotalCost_ictSupplies(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost_ictSupplies" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear1_ictSupplies" />

                            </td>

                            <!-- ====YEAR 2====  -->

                            <!-- qty -->
                            <td class="text-center">
                                <input type="number" min="1"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.qty2_ictSupplies" @input="calculateTotalCost_ictSupplies(item)" />
                            </td>

                            <!-- total cost -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    v-model="item.total_cost2_ictSupplies" readonly />
                            </td>

                            <!-- annual total -->
                            <td class="text-center">
                                <input type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                    readonly :value="annualTotalYear2_ictSupplies" />
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon icon="fa-solid fa-circle-plus" class="bg-green-500 p-1 rounded-full"
                            @click="addRowSuppMater" style="color: #ffffff" />
                    </button>
                    <!-- <button class="pl-1">
                <font-awesome-icon
                    icon="fa-solid fa-circle-minus"
                    class="bg-red-500 p-1 rounded-full"
                    style="color: #ffffff"
                    @click="removeRow(index)"
                />
            </button> -->
                </div>
            </div>

            <!-- TOTAL for ICT Supplies and Materials -->
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ {{ total_ictSupplies.toFixed(2) }}
            </div>
        </div>

        <div class="border-t-2 border-black flex justify-between py-10 mt-10 font-bold">
            <div class="flex gap-8">
                <div>YEAR 1 TOTAL: ₱ {{ totalYear1.toFixed(2) }}</div>
                <div>YEAR 2 TOTAL: ₱ {{ totalYear2.toFixed(2) }}</div>
            </div>

            <div class="flex">
                <div>GRAND TOTAL: ₱ {{ grandTotal.toFixed(2) }}</div>
            </div>
        </div>

        <div class="py-3 flex flex-row justify-end">
            <div class="flex flex-row gap-3">
                <PrimaryButton type="submit" class="bg-blue-600">
                    Save
                </PrimaryButton>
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
import TextInput from "../TextInput.vue";
// import Dropdown from "../Dropdown.vue";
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
    data() {
        return {
            form: {

            },


            totalYear1: 0,
            totalYear2: 0,
            grandTotal: 0,

            // ICT equipment
            internal_ict: [{
                unit_cost_ictEquipment: 0, qty_ictEquipment: 0, total_cost_ictEquipment: 0,
                qty2_ictEquipment: 0, total_cost2_ictEquipment: 0
            }],
            total_ictEquipment: 0,
            annualTotalYear1_ictEquipment: 0,
            annualTotalYear2_ictEquipment: 0,


            // Print equipment
            internal_print: [{
                unit_cost_printEquipment: 0, qty_printEquipment: 0, total_cost_printEquipment: 0,
                qty2_printEquipment: 0, total_cost2_printEquipment: 0
            }],
            total_printEquipment: 0,
            annualTotalYear1_printEquipment: 0,
            annualTotalYear2_printEquipment: 0,

            // Communication equipment
            internal_comm: [{
                unit_cost_communication: 0, qty_communication: 0, total_cost_communication: 0,
                qty2_communication: 0, total_cost2_communication: 0
            }],
            total_communication: 0,
            annualTotalYear1_communication: 0,
            annualTotalYear2_communication: 0,

            // ICT software
            internal_ict_soft: [{
                unit_cost_ictSoftware: 0,
                qty_ictSoftware: 0,
                total_cost_ictSoftware: 0,
                qty2_ictSoftware: 0,
                total_cost2_ictSoftware: 0
            }],
            total_ictSoftware: 0,
            annualTotalYear1_ictSoftware: 0,
            annualTotalYear2_ictSoftware: 0,

            // ICT Equipment Semi-Expendable
            internal_ict_equip_semi: [{
                unit_cost_semiExpendable: 0, qty_semiExpendable: 0, total_cost_semiExpendable: 0,
                qty2_semiExpendable: 0, total_cost2_semiExpendable: 0
            }],
            total_semiExpendable: 0,
            annualTotalYear1_semiExpendable: 0,
            annualTotalYear2_semiExpendable: 0,

            // ICT Software Subscription
            internal_soft_sub: [{
                unit_cost_softwareSubscription: 0, qty_softwareSubscription: 0, total_cost_softwareSubscription: 0,
                qty2_softwareSubscription: 0, total_cost2_softwareSubscription: 0
            }],
            total_softwareSubscription: 0,
            annualTotalYear1_softwareSubscription: 0,
            annualTotalYear2_softwareSubscription: 0,

            // Internet Subscription
            internal_sub_inter: [{
                unit_cost_internetSubscription: 0, qty_internetSubscription: 0, total_cost_internetSubscription: 0,
                qty2_internetSubscription: 0, total_cost2_internetSubscription: 0
            }],
            total_internetSubscription: 0,
            annualTotalYear1_internetSubscription: 0,
            annualTotalYear2_internetSubscription: 0,

            // ICT Supplies and Materials
            internal_supp_mater: [{
                unit_cost_ictSupplies: 0, qty_ictSupplies: 0, total_cost_ictSupplies: 0,
                qty2_ictSupplies: 0, total_cost2_ictSupplies: 0
            }],
            total_ictSupplies: 0,
            annualTotalYear1_ictSupplies: 0,
            annualTotalYear2_ictSupplies: 0,
        };
    },

    setup() {
        // const services = reactive([
        //     {
        //         status: "",
        //         calendar: "",
        //     },
        // ]);

        // const removeRow = (index) => {
        //     if (services.length > 1) {
        //         services.splice(index, 1);
        //     }
        // };

        const internal_ict = reactive([{ internal_ict: "" }]);
        
        const addRowICT = () => {
            internal_ict.push({ internal_ict: "" });
        };

        const internal_print = reactive([{ internal_print: "" }]);

        const addRowPrnt = () => {
            internal_print.push({ internal_print: "" });
        };

        const internal_comm = reactive([{ internal_comm: "" }]);

        const addRowComm = () => {
            internal_comm.push({ internal_comm: "" });
        };

        const internal_ict_soft = reactive([{ internal_ict_soft: "" }]);

        const addRowICTSoft = () => {
            internal_ict_soft.push({ internal_ict_soft: "" });
        };

        const internal_ict_equip_semi = reactive([{ internal_ict_equip_semi: "" }]);

        const addRowEquiSemi = () => {
            internal_ict_equip_semi.push({ internal_ict_equip_semi: "" });
        };

        const internal_soft_sub = reactive([{ internal_soft_sub: "" }]);

        const addRowSoftSub = () => {
            internal_soft_sub.push({ internal_soft_sub: "" });
        };

        const internal_sub_inter = reactive([{ internal_sub_inter: "" }]);

        const addRowSubInter = () => {
            internal_sub_inter.push({ internal_sub_inter: "" });
        };

        const internal_supp_mater = reactive([{ internal_supp_mater: "" }]);

        const addRowSuppMater = () => {
            internal_supp_mater.push({ internal_supp_mater: "" });
        };

        // const removeRow = (index) => {
        //     if (services.length > 1) {
        //         services.splice(index, 1);
        //     }
        // };
        return {
            internal_ict,
            internal_print,
            internal_comm,
            internal_ict_soft,
            internal_ict_equip_semi,
            internal_soft_sub,
            internal_sub_inter,
            internal_supp_mater,
            addRowICT,
            addRowPrnt,
            addRowComm,
            addRowICTSoft,
            addRowEquiSemi,
            addRowSoftSub,
            addRowSubInter,
            addRowSuppMater,
            // removeRow,
        };
    },

    methods: {

        
        // to calculate costs : ict equipments
        calculateTotalCost_ictEquipment(item) {
            const quantity1 = parseFloat(item.qty_ictEquipment);
            const quantity2 = parseFloat(item.qty2_ictEquipment);
            const unitCost = parseFloat(item.unit_cost_ictEquipment);

            if (!isNaN(quantity1) && !isNaN(unitCost)) {
                item.total_cost_ictEquipment = quantity1 * unitCost;
            } else {
                item.total_cost_ictEquipment = 0;
            }

            if (!isNaN(quantity2) && !isNaN(unitCost)) {
                item.total_cost2_ictEquipment = quantity2 * unitCost;
            } else {
                item.total_cost2_ictEquipment = 0;
            }

            this.calculateAnnualTotal_ictEquipment();
        },

        calculateAnnualTotal_ictEquipment() {
            this.annualTotalYear1_ictEquipment = this.internal_ict.reduce((total, item) => total + item.total_cost_ictEquipment, 0);
            this.annualTotalYear2_ictEquipment = this.internal_ict.reduce((total, item) => total + item.total_cost2_ictEquipment, 0);

            this.calculateTotal_ictEquipment();
        },

        calculateTotal_ictEquipment() {
            this.total_ictEquipment = this.annualTotalYear1_ictEquipment + this.annualTotalYear2_ictEquipment;

            this.calculateTotals();
        },

        // to calculate costs : print equipments
        calculateTotalCost_printEquipment(item) {
            const quantity1 = parseFloat(item.qty_printEquipment);
            const quantity2 = parseFloat(item.qty2_printEquipment);
            const unitCost = parseFloat(item.unit_cost_printEquipment);

            if (!isNaN(quantity1) && !isNaN(unitCost)) {
                item.total_cost_printEquipment = quantity1 * unitCost;
            } else {
                item.total_cost_printEquipment = 0;
            }

            if (!isNaN(quantity2) && !isNaN(unitCost)) {
                item.total_cost2_printEquipment = quantity2 * unitCost;
            } else {
                item.total_cost2_printEquipment = 0;
            }

            this.calculateAnnualTotal_printEquipment();
        },

        calculateAnnualTotal_printEquipment() {
            this.annualTotalYear1_printEquipment = this.internal_print.reduce((total, item) => total + item.total_cost_printEquipment, 0);
            this.annualTotalYear2_printEquipment = this.internal_print.reduce((total, item) => total + item.total_cost2_printEquipment, 0);

            this.calculateTotal_printEquipment();
        },

        calculateTotal_printEquipment() {
            this.total_printEquipment = this.annualTotalYear1_printEquipment + this.annualTotalYear2_printEquipment;
            this.calculateTotals();
        },

        // to calculate costs: communication equipment
        calculateTotalCost_communication(item) {
            const quantity1 = parseFloat(item.qty_communication);
            const quantity2 = parseFloat(item.qty2_communication);
            const unitCost = parseFloat(item.unit_cost_communication);

            if (!isNaN(quantity1) && !isNaN(unitCost)) {
                item.total_cost_communication = quantity1 * unitCost;
            } else {
                item.total_cost_communication = 0;
            }

            if (!isNaN(quantity2) && !isNaN(unitCost)) {
                item.total_cost2_communication = quantity2 * unitCost;
            } else {
                item.total_cost2_communication = 0;
            }

            this.calculateAnnualTotal_communication();
        },

        calculateAnnualTotal_communication() {
            this.annualTotalYear1_communication = this.internal_comm.reduce((total, item) => total + item.total_cost_communication, 0);
            this.annualTotalYear2_communication = this.internal_comm.reduce((total, item) => total + item.total_cost2_communication, 0);

            this.calculateTotal_communication();
        },

        calculateTotal_communication() {
            this.total_communication = this.annualTotalYear1_communication + this.annualTotalYear2_communication;
            this.calculateTotals();
        },

        // to calculate costs : ICT Software
        calculateTotalCost_ictSoftware(item) {
            const quantity1 = parseFloat(item.qty_ictSoftware);
            const quantity2 = parseFloat(item.qty2_ictSoftware);
            const unitCost = parseFloat(item.unit_cost_ictSoftware);

            if (!isNaN(quantity1) && !isNaN(unitCost)) {
                item.total_cost_ictSoftware = quantity1 * unitCost;
            } else {
                item.total_cost_ictSoftware = 0;
            }

            if (!isNaN(quantity2) && !isNaN(unitCost)) {
                item.total_cost2_ictSoftware = quantity2 * unitCost;
            } else {
                item.total_cost2_ictSoftware = 0;
            }

            this.calculateAnnualTotal_ictSoftware();
        },

        calculateAnnualTotal_ictSoftware() {
            this.annualTotalYear1_ictSoftware = this.internal_ict_soft.reduce((total, item) => total + item.total_cost_ictSoftware, 0);
            this.annualTotalYear2_ictSoftware = this.internal_ict_soft.reduce((total, item) => total + item.total_cost2_ictSoftware, 0);

            this.calculateTotal_ictSoftware();
        },

        calculateTotal_ictSoftware() {
            this.total_ictSoftware = this.annualTotalYear1_ictSoftware + this.annualTotalYear2_ictSoftware;
            this.calculateTotals();
        },

        // to calculate costs : ICT Equipment Semi-Expendable
        calculateTotalCost_semiExpendable(item) {
            const quantity1 = parseFloat(item.qty_semiExpendable);
            const quantity2 = parseFloat(item.qty2_semiExpendable);
            const unitCost = parseFloat(item.unit_cost_semiExpendable);

            if (!isNaN(quantity1) && !isNaN(unitCost)) {
                item.total_cost_semiExpendable = quantity1 * unitCost;
            } else {
                item.total_cost_semiExpendable = 0;
            }

            if (!isNaN(quantity2) && !isNaN(unitCost)) {
                item.total_cost2_semiExpendable = quantity2 * unitCost;
            } else {
                item.total_cost2_semiExpendable = 0;
            }

            this.calculateAnnualTotal_semiExpendable();
        },

        calculateAnnualTotal_semiExpendable() {
            this.annualTotalYear1_semiExpendable = this.internal_ict_equip_semi.reduce((total, item) => total + item.total_cost_semiExpendable, 0);
            this.annualTotalYear2_semiExpendable = this.internal_ict_equip_semi.reduce((total, item) => total + item.total_cost2_semiExpendable, 0);

            this.calculateTotal_semiExpendable();
        },

        calculateTotal_semiExpendable() {
            this.total_semiExpendable = this.annualTotalYear1_semiExpendable + this.annualTotalYear2_semiExpendable;
            this.calculateTotals();
        },

        // to calculate costs : ICT Software Subscription
        calculateTotalCost_softwareSubscription(item) {
            const quantity1 = parseFloat(item.qty_softwareSubscription);
            const quantity2 = parseFloat(item.qty2_softwareSubscription);
            const unitCost = parseFloat(item.unit_cost_softwareSubscription);

            if (!isNaN(quantity1) && !isNaN(unitCost)) {
                item.total_cost_softwareSubscription = quantity1 * unitCost;
            } else {
                item.total_cost_softwareSubscription = 0;
            }

            if (!isNaN(quantity2) && !isNaN(unitCost)) {
                item.total_cost2_softwareSubscription = quantity2 * unitCost;
            } else {
                item.total_cost2_softwareSubscription = 0;
            }

            this.calculateAnnualTotal_softwareSubscription();
        },

        calculateAnnualTotal_softwareSubscription() {
            this.annualTotalYear1_softwareSubscription = this.internal_soft_sub.reduce((total, item) => total + item.total_cost_softwareSubscription, 0);
            this.annualTotalYear2_softwareSubscription = this.internal_soft_sub.reduce((total, item) => total + item.total_cost2_softwareSubscription, 0);

            this.calculateTotal_softwareSubscription();
        },

        calculateTotal_softwareSubscription() {
            this.total_softwareSubscription = this.annualTotalYear1_softwareSubscription + this.annualTotalYear2_softwareSubscription;
            this.calculateTotals();
        },

        // to calculate costs : Internet Subscription
        calculateTotalCost_internetSubscription(item) {
            const quantity1 = parseFloat(item.qty_internetSubscription);
            const quantity2 = parseFloat(item.qty2_internetSubscription);
            const unitCost = parseFloat(item.unit_cost_internetSubscription);

            if (!isNaN(quantity1) && !isNaN(unitCost)) {
                item.total_cost_internetSubscription = quantity1 * unitCost;
            } else {
                item.total_cost_internetSubscription = 0;
            }

            if (!isNaN(quantity2) && !isNaN(unitCost)) {
                item.total_cost2_internetSubscription = quantity2 * unitCost;
            } else {
                item.total_cost2_internetSubscription = 0;
            }

            this.calculateAnnualTotal_internetSubscription();
        },

        calculateAnnualTotal_internetSubscription() {
            this.annualTotalYear1_internetSubscription = this.internal_sub_inter.reduce((total, item) => total + item.total_cost_internetSubscription, 0);
            this.annualTotalYear2_internetSubscription = this.internal_sub_inter.reduce((total, item) => total + item.total_cost2_internetSubscription, 0);

            this.calculateTotal_internetSubscription();
        },

        calculateTotal_internetSubscription() {
            this.total_internetSubscription = this.annualTotalYear1_internetSubscription + this.annualTotalYear2_internetSubscription;
            this.calculateTotals();
        },

        // to calculate costs : ICT Supplies and Materials
        calculateTotalCost_ictSupplies(item) {
            const quantity1 = parseFloat(item.qty_ictSupplies);
            const quantity2 = parseFloat(item.qty2_ictSupplies);
            const unitCost = parseFloat(item.unit_cost_ictSupplies);

            if (!isNaN(quantity1) && !isNaN(unitCost)) {
                item.total_cost_ictSupplies = quantity1 * unitCost;
            } else {
                item.total_cost_ictSupplies = 0;
            }

            if (!isNaN(quantity2) && !isNaN(unitCost)) {
                item.total_cost2_ictSupplies = quantity2 * unitCost;
            } else {
                item.total_cost2_ictSupplies = 0;
            }

            this.calculateAnnualTotal_ictSupplies();
        },

        calculateAnnualTotal_ictSupplies() {
            this.annualTotalYear1_ictSupplies = this.internal_supp_mater.reduce((total, item) => total + item.total_cost_ictSupplies, 0);
            this.annualTotalYear2_ictSupplies = this.internal_supp_mater.reduce((total, item) => total + item.total_cost2_ictSupplies, 0);

            this.calculateTotal_ictSupplies();
        },

        calculateTotal_ictSupplies() {
            this.total_ictSupplies = this.annualTotalYear1_ictSupplies + this.annualTotalYear2_ictSupplies;
            this.calculateTotals();
        },

        // =========================
        // calculate overall
        // =========================

        calculateTotals() {
            // Calculate total for year 1
            this.totalYear1 = this.annualTotalYear1_ictEquipment + this.annualTotalYear1_printEquipment + this.annualTotalYear1_communication + this.annualTotalYear1_ictSoftware + this.annualTotalYear1_semiExpendable + this.annualTotalYear1_softwareSubscription + this.annualTotalYear1_internetSubscription + this.annualTotalYear1_ictSupplies;

            // Calculate total for year 2
            this.totalYear2 = this.annualTotalYear2_ictEquipment + this.annualTotalYear2_printEquipment + this.annualTotalYear2_communication + this.annualTotalYear2_ictSoftware + this.annualTotalYear2_semiExpendable + this.annualTotalYear2_softwareSubscription + this.annualTotalYear2_internetSubscription + this.annualTotalYear2_ictSupplies;

            // Calculate grand total
            this.grandTotal = this.totalYear1 + this.totalYear2;

        },


        reset: function () {

        },

        save: function (data) {

        },
    },
};
</script>
