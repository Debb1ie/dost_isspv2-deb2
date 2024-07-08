<!-- HOW TO USE only works on library(use mixin for the other/too complicated tables) -->

<!-- CALLING THE COMPONENT - make sure to import the component
 <table-infinite :key = "keyTable" @row-clicked="edit_data" :defaultSort="sortBy"
            :search-query="searchQuery" :api-route="apiRoute" :columns="columns" :sortableColumns="sortableColumns" :tableRowID="tableRowID"></table-infinite>
-->
<!-- To get the data from a row, 
 @row-clicked="edit_data" -> edit_data is a function IN YOUR PARENT CODE(one who calls this component) -- usually used for opening the modal

code in the parent component:
edit_data(rowData) {
    this.editMode = true;
    const record = rowData;
}


THIS WILL LET YOU ACCESS THE data in the row clicked

 -->

<!-- props to be passed: example
 defaultSort: "someColumnName", -- default sorting
 searchQuery: "",
keyTable: 0,  ---- for refreshing
apiRoute: '/get-agencies-library', -- where to get the data
columns: {
    'column header name presented to the user' : 'column header name in the database'
    'AGENCY CODE': 'agn_code',
    'AGENCY / INSTITUTION': 'agn_name',
    'AGENCY HEAD': ['agn_head_fname', 'agn_head_mi', 'agn_head_lname', 'agn_head_sfx'], --- if you need to concat multiple data make it into an array
    'ESTIMATED COST PER UOM': (row) => `$${row.itm_cost.toFixed(2)}`, --- or if you need to pass a callback function if it needs more finetuning
    'OFFICIAL WEBSITE LINK': 'agn_website',
},
sortableColumns: ['AGENCY CODE', 'AGENCY / INSTITUTION'], --- define what columns are sortable
tableRowID: 'agn_id', --- define the row id(needed for vue refreshing)

-->

<!-- To be able to search/filter the table
    Just refresh the table by adding +1 to the keyTable prop when calling the component
    --- this is in the parent component
    addKeyTable(){
    this.keyTable += 1; --assuming that keyTable is a data in your parent component
    }

-->

<template>
    <div class="table-container" ref="scrollableTableContainer">
        <table class="w-full table-auto border border-collapse mr-6 mb-6 scrollable-table">
            <thead class="border bg-container">
                <tr class="border mx-5 text-left">
                    <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title"
                    v-for="(value, key) in columns" :key="key">
                        <div class="flex items-center">
                            <div v-if="sortableColumns.includes(key)" class="flex flex-col gap-0 mr-1" style="cursor:pointer" >
                                <span style="margin-bottom: -8px;" class="hover:text-gray-500" @click="sortColumn(value, 'ASC')">▲</span>
                                <span class="hover:text-gray-500" @click="sortColumn(value, 'DESC')">▼</span>
                            </div>
                            <div class="text-left">{{ key }}</div>
                        </div>
                    </td>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(row, index) in data" :key="row[tableRowID]" @click="rowClicked(index)"
                class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200 text-sm">
                    <td v-for="(value, key) in columns" :key="key" 
                    class="border px-4 py-2 truncate-text">
                    <template v-if="Array.isArray(getCellValue(row, value))">
                        <!-- If it's an array, use v-for to render each item -->
                        <div v-for="(item, index) in getCellValue(row, value)" :key="index">
                            {{ item }}
                        </div>
                    </template>
                    <template v-else>
                        <!-- If it's not an array, render the value directly -->
                        <div>{{ getCellValue(row, value) }}</div>
                    </template>
                </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div v-if="loading" class="loading-container">
        <i class="fas fa-spinner fa-spin"></i> <!-- Font Awesome spinner -->
    </div>
</template>

<script>
import axios from 'axios';

export default {
    props: {
        apiRoute: {
            type: String,
            required: true,
        },
        columns: {
            type: Object,
            required: true,
        },
        sortableColumns: {
            type: Array,
            default: () => [],
        },
        tableRowID: {
            type: String,
            default: 'id',
        },
        searchQuery: String,
        defaultSort: {
            type: String,
            default: 'id',
        },
    },
    emits: ['row-clicked'],
    data() {
        return {
            data: [],
            search: this.searchQuery || '',
            sortBy: this.defaultSort,
            sortDirection: 'ASC',
            page: 1,
            loading: false,
            hasMoreData: true, 
        };
    },
    mounted() {
        this.$refs.scrollableTableContainer.addEventListener('scroll', this.checkScroll);
        this.fetchData();
    },
    methods: {
        rowClicked(index) {
            // Emit an event named 'row-clicked' and pass the row data as payload
            this.$emit('row-clicked', this.data[index]);
        },
        async fetchData() {
            // Only fetch data if there's more data to fetch
            if (!this.hasMoreData || this.loading) return;

            this.loading = true;
            const params = new URLSearchParams({
                searchString: this.search,
                orderByColumn: this.sortBy,
                orderDirection: this.sortDirection,
                page: this.page, // Include the current page number in the request
            }).toString();
            const url = `${this.apiRoute}?${params}`;
            try {
                const response = await axios.get(url);
                // Append new data to existing data
                this.data = [...this.data, ...response.data.data]; // Assuming the response follows Laravel's pagination format
                this.page++; // Increment the page number for the next call
                // Check if there's more data to fetch
                this.hasMoreData = response.data.current_page < response.data.last_page;
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                this.loading = false;
            }
        },
        checkScroll() {
            const container = this.$refs.scrollableTableContainer;
            if (container) {
                const isBottom = container.scrollHeight - container.scrollTop === container.clientHeight;
                if (isBottom && this.hasMoreData && !this.loading) {
                this.fetchData();
                }
            }
        },
        getCellValue(row, value) {
            // if you want to add break lines per array (use the call back function method, and return an array)
            if (Array.isArray(value)) {
                const returnValue = value.map(key => row[key]).join(' ')
                return [returnValue];
            }
    
            if (typeof value === 'function') {
                // Execute the function and return its result directly
                return value(row);
            }
            
            // Return a single value wrapped in an array for consistency
            return [row[value]];
        },

        sortColumn(column, order) {
            const currentColumn = this.sortBy;
            const curretnDirection = this.sortDirection;

            console.log(this.apiRoute);


            if (column === currentColumn && order === curretnDirection){
                return;
            }
            // just refresh the variables
            this.sortBy = column;
            this.sortDirection = order;
            this.page = 1;
            this.data = [];
            this.loading = false
            this.hasMoreData = true,
            this.fetchData();
        }
    },
    beforeDestroy() {
        // Clean up the event listener when the component is destroyed
        if (this.$refs.scrollableTableContainer) {
        this.$refs.scrollableTableContainer.removeEventListener('scroll', this.checkScroll);
        }
    },
};
</script>

<style>
.table-container {
    max-height: 500px; /* Adjust based on your needs */
    overflow-y: auto; /* Enables vertical scrolling */
}

.loading-container {
  text-align: center;
  padding: 10px;
}
.fa-spinner {
  font-size: 24px; /* Adjust size */
}
</style>