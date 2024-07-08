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
                    class="border px-4 py-2">{{ getCellValue(row, value) }}</td>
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
    },
    data() {
        return {
            data: [],
            search: this.searchQuery || '',
            sortBy: this.sortableColumns.length > 0 ? this.columns[this.sortableColumns[0]] : 'id',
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
            if (Array.isArray(value)) {
                return value.map(key => row[key]).join(' ');
            }
            return row[value];
        },

        sortColumn(column, order) {
            const currentColumn = this.sortBy;
            const curretnDirection = this.sortDirection;

            if (column === currentColumn && order === curretnDirection){
                return;
            }
            this.sortBy = column;
            this.sortDirection = order;
            this.page = 1;
            this.data = [];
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

.scrollable-table {
    min-height: 300px; /* Adjust based on your needs */
}
.loading-container {
  text-align: center;
  padding: 10px;
}
.fa-spinner {
  font-size: 24px; /* Adjust size */
}
</style>