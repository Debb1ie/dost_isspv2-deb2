<template>
    <table class="w-full table-auto border border-collapse mr-6 mb-6">
        <thead class="border bg-container">
            <tr class="border mx-5 text-left">
                <td class="mx-5 py-1 pl-5 text-left border-r-2 border-white thead-title"
                v-for="(value, key) in columns" :key="key">
                    <div class="flex items-center">
                        <div v-if="sortableColumns.includes(key)" class="flex flex-col gap-0 mr-1" style="cursor:pointer" @click="sortColumn(value)">
                            <span style="margin-bottom: -8px;" class="hover:text-gray-500">▲</span>
                            <span class="hover:text-gray-500">▼</span>
                        </div>
                        <div class="text-left">{{ key }}</div>
                    </div>
                </td>
            </tr>
        </thead>
        <tbody>
            <tr v-for="row in data" :key="row[tableRowID]"
            class="border mx-5 text-left align-text-top odd:white even:bg-gray-100 hover:bg-gray-200 text-sm">
                <td v-for="(value, key) in columns" :key="key"
                class="border px-4 py-2">{{ getCellValue(row, value) }}</td>
            </tr>
        </tbody>
    </table>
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
        };
    },
    mounted() {
        this.fetchData();
    },
    methods: {
        async fetchData(searchString = this.search, orderByColumn = this.sortBy, orderDirection = this.sortDirection) {
            const params = new URLSearchParams({
                searchString,
                orderByColumn,
                orderDirection
            }).toString();
            const url = `${this.apiRoute}?${params}`;
            try {
                const response = await axios.get(url);
                this.data = response.data;
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        },

        getCellValue(row, value) {
            if (Array.isArray(value)) {
                return value.map(key => row[key]).join(' ');
            }
            return row[value];
        },

        sortColumn(column) {
            const currentColumn = this.sortBy;
            const curretnDirection = this.sortDirection;
            const defaultDirection = 'ASC';
            if (currentColumn === column) {
                this.sortDirection = curretnDirection === 'ASC' ? 'DESC' : 'ASC';;
            }else {
                this.sortBy = column;
                this.sortDirection = defaultDirection;
            }
            this.fetchData(this.search, column, this.sortDirection);
        }
    },
};
</script>