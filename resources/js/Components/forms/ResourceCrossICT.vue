<template>
    <div class="mx-5 p-5 text-gray-700 bg-white">
        <p
            class="bg-gray-300 border-2 border-gray-400 border-dotted text-sm py-3.5 px-3.5"
        >
            Fill-in Instructions:<br />
            <br />
            - Specify the ICT equipment to be deployed. <br />
            - Indicate the location where the ICT equipment will be deployed.<br />
            - Specify the number of units to be deployed corresponding the year
            you intent to develop the proposed ICT Projects, IS, sub-systems or
            modules.<br />
            - Include continuining costs of existing operational
            applications/information systems/databases.<br />
            - Indicate the physical targets and corresponding estimated cost
            needed for each budget item.
        </p>

        <div class="py-5">
            <select
                class="rounded-full p-3 text-white bg-blue-900 flex justify-start w-80"
            >
                <option class="text-white">CROSS-AGENCY ICT PROJECT 1</option>
            </select>
        </div>

        <p
            class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3"
        >
            ICT EQUIPMENT
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table
                    class="table-auto border border-collapse text-sm ml-3 rounded-t-md"
                >
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white text-center px-10"
                            >
                                OFFICE
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-10"
                            >
                                ITEM
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                UNIT COST
                            </th>

                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                CO/MODE
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2024
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>

                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in cross_ict" :key="item">
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon
                            icon="fa-solid fa-circle-plus"
                            class="bg-green-500 p-1 rounded-full"
                            @click="AddRowCrossICT"
                            style="color: #ffffff"
                        />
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
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ 0.00
            </div>
        </div>

        <p
            class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3"
        >
            PRINTING EQUIPMENT
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table
                    class="table-auto border border-collapse text-sm ml-3 rounded-t-md"
                >
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white text-center px-10"
                            >
                                OFFICE
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-10"
                            >
                                ITEM
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                UNIT COST
                            </th>

                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                CO/MODE
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2024
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>

                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in cross_print" :key="item">
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon
                            icon="fa-solid fa-circle-plus"
                            class="bg-green-500 p-1 rounded-full"
                            @click="AddRowCrossPrnt"
                            style="color: #ffffff"
                        />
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
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ 0.00
            </div>
        </div>
        <p
            class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3"
        >
            COMMUNICATION EQUIPMENT
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table
                    class="table-auto border border-collapse text-sm ml-3 rounded-t-md"
                >
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white text-center px-10"
                            >
                                OFFICE
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-10"
                            >
                                ITEM
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                UNIT COST
                            </th>

                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                CO/MODE
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2024
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>

                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in cross_comm" :key="item">
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon
                            icon="fa-solid fa-circle-plus"
                            class="bg-green-500 p-1 rounded-full"
                            @click="AddRowCrossComm"
                            style="color: #ffffff"
                        />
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
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ 0.00
            </div>
        </div>

        <p
            class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3"
        >
            ICT SOFTWARE
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table
                    class="table-auto border border-collapse text-sm ml-3 rounded-t-md"
                >
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white text-center px-10"
                            >
                                OFFICE
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-10"
                            >
                                ITEM
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                UNIT COST
                            </th>

                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                CO/MODE
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2024
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>

                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in cross_ict_soft" :key="item">
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon
                            icon="fa-solid fa-circle-plus"
                            class="bg-green-500 p-1 rounded-full"
                            @click="AddRowCrossICTSoft"
                            style="color: #ffffff"
                        />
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
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ 0.00
            </div>
        </div>

        <p
            class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3"
        >
            ICT EQUIPMENT (SEMI-EXPENDABLE)
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table
                    class="table-auto border border-collapse text-sm ml-3 rounded-t-md"
                >
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white text-center px-10"
                            >
                                OFFICE
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-10"
                            >
                                ITEM
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                UNIT COST
                            </th>

                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                CO/MODE
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2024
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>

                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(item, index) in cross_ict_equip_semi"
                            :key="item"
                        >
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon
                            icon="fa-solid fa-circle-plus"
                            class="bg-green-500 p-1 rounded-full"
                            @click="AddRowCrossEquiSemi"
                            style="color: #ffffff"
                        />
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
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ 0.00
            </div>
        </div>

        <p
            class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3"
        >
            ICT SOFTWARE SUBSCRIPTION
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table
                    class="table-auto border border-collapse text-sm ml-3 rounded-t-md"
                >
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white text-center px-10"
                            >
                                OFFICE
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-10"
                            >
                                ITEM
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                UNIT COST
                            </th>

                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                CO/MODE
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2024
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>

                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in cross_soft_sub" :key="item">
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon
                            icon="fa-solid fa-circle-plus"
                            class="bg-green-500 p-1 rounded-full"
                            @click="AddRowCrossSoftSub"
                            style="color: #ffffff"
                        />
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
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ 0.00
            </div>
        </div>

        <p
            class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3"
        >
            ICT SUBSCRIPTION (INTERNET SUBSCRIPTION)
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table
                    class="table-auto border border-collapse text-sm ml-3 rounded-t-md"
                >
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white text-center px-10"
                            >
                                OFFICE
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-10"
                            >
                                ITEM
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                UNIT COST
                            </th>

                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                CO/MODE
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2024
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>

                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item, index) in cross_sub_inter" :key="item">
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon
                            icon="fa-solid fa-circle-plus"
                            class="bg-green-500 p-1 rounded-full"
                            @click="AddRowCrossSubInter"
                            style="color: #ffffff"
                        />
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
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ 0.00
            </div>
        </div>

        <p
            class="font-bold bg-blue-700 rounded-t-md text-white indent-3.5 py-3.5 px-3.5 mt-3"
        >
            ICT SUPPLIES AND MATERIALS
        </p>

        <div class="border-b-2 border-x-2 py-5">
            <div class="flex">
                <table
                    class="table-auto border border-collapse text-sm ml-3 rounded-t-md"
                >
                    <thead class="border text-white bg-blue-900 rounded-t-md">
                        <tr class="border text-white">
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white text-center px-10"
                            >
                                OFFICE
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-10"
                            >
                                ITEM
                            </th>
                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                UNIT COST
                            </th>

                            <th
                                rowspan="2"
                                scope="col"
                                class="border-r-2 border-white px-3"
                            >
                                CO/MODE
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2024
                            </th>

                            <th
                                colspan="3"
                                scope="colgroup"
                                class="border-r-2 border-white"
                            >
                                2025
                            </th>
                        </tr>
                        <tr>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>

                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                QUANTITY
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                TOTAL COST
                            </th>
                            <th
                                scope="col"
                                class="border-r-2 border-white px-3 text-xs"
                            >
                                ANNUAL TOTAL
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(item, index) in cross_supp_mater"
                            :key="item"
                        >
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <select
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                >
                                    <option></option>
                                    <option>fasdfsd</option>
                                </select>
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>

                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                            <td class="text-center">
                                <input
                                    type="text"
                                    class="border-transparent rounded text-center w-full bg-gray-100 border-r-2 border-white"
                                />
                                <!-- id="hierarchy" v-model="item.hierarchy" -->
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="flex mt-12 mx-2">
                    <button>
                        <font-awesome-icon
                            icon="fa-solid fa-circle-plus"
                            class="bg-green-500 p-1 rounded-full"
                            @click="AddRowCrossSuppMater"
                            style="color: #ffffff"
                        />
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
            <div class="flex justify-start px-3 py-2 font-bold">
                TOTAL: ₱ 0.00
            </div>
        </div>
        <div
            class="border-t-2 border-black flex justify-between py-10 mt-10 font-bold"
        >
            <div class="flex gap-8">
                <div>YEAR 1 TOTAL: ₱ 0.00</div>
                <div>YEAR 2 TOTAL: ₱ 0.00</div>
            </div>

            <div class="flex">
                <div>GRAND TOTAL: ₱ 0.00</div>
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
                numEmployees: "",
                orgChart: "",
            },
            planner: {
                nameIsPlanner: "",
                emailAdd: "",
                plantillaPosition: "",
                contactNum: "",
            },
        };
    },

    setup() {
        const cross_ict = reactive([{ cross_ict: "" }]);

        const AddRowCrossICT = () => {
            cross_ict.push({ cross_ict: "" });
        };

        const cross_print = reactive([{ cross_print: "" }]);

        const AddRowCrossPrnt = () => {
            cross_print.push({ cross_print: "" });
        };

        const cross_comm = reactive([{ cross_comm: "" }]);

        const AddRowCrossComm = () => {
            cross_comm.push({ cross_comm: "" });
        };

        const cross_ict_soft = reactive([{ cross_ict_soft: "" }]);

        const AddRowCrossICTSoft = () => {
            cross_ict_soft.push({ cross_ict_soft: "" });
        };

        const cross_ict_equip_semi = reactive([{ cross_ict_equip_semi: "" }]);

        const AddRowCrossEquiSemi = () => {
            cross_ict_equip_semi.push({ cross_ict_equip_semi: "" });
        };

        const cross_soft_sub = reactive([{ cross_soft_sub: "" }]);

        const AddRowCrossSoftSub = () => {
            cross_soft_sub.push({ cross_soft_sub: "" });
        };

        const cross_sub_inter = reactive([{ cross_sub_inter: "" }]);

        const AddRowCrossSubInter = () => {
            cross_sub_inter.push({ cross_sub_inter: "" });
        };

        const cross_supp_mater = reactive([{ cross_supp_mater: "" }]);

        const AddRowCrossSuppMater = () => {
            cross_supp_mater.push({ cross_supp_mater: "" });
        };

        // const removeRow = (index) => {
        //     if (services.length > 1) {
        //         services.splice(index, 1);
        //     }
        // };
        return {
            cross_ict,
            cross_print,
            cross_comm,
            cross_ict_soft,
            cross_ict_equip_semi,
            cross_soft_sub,
            cross_sub_inter,
            cross_supp_mater,
            AddRowCrossICT,
            AddRowCrossPrnt,
            AddRowCrossComm,
            AddRowCrossICTSoft,
            AddRowCrossEquiSemi,
            AddRowCrossSoftSub,
            AddRowCrossSubInter,
            AddRowCrossSuppMater,
            // removeRow,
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
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        reset2: function () {
            this.planner = {
                nameIsPlanner: "",
                emailAdd: "",
                plantillaPosition: "",
                contactNum: "",
                organiUnit: "",
            };
        },

        save2: function (data) {
            axios
                .post("/store-isplanner", data)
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
