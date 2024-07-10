import { ref, onMounted } from 'vue'

// by convention, composable function names start with "use"
export function useTableData(route, defaultOrderBy = null) { 
    // state encapsulated and managed by the composable
    const data = ref([]);
    const error = ref(null);
    const pageNumber = ref(1)
    const pageSize = ref(50)
    const columnOrder = ref(defaultOrderBy)
    const columnDirection = ref('asc')
    const searchValue = ref('')
    const loading = ref(false)
    const hasMoreData = ref(true)

    function sortColumn(column) {
        // sort data by column
        if(columnOrder.value === column) {
            columnDirection.value = columnDirection.value === 'asc' ? 'desc' : 'asc';
        } else {
            columnDirection.value = 'asc';
        }
        columnOrder.value = column;
        resetTable();
    }

    function search(value){
        searchValue.value = value;
        resetTable();
    }

    function resetTable(){
        const defaultPageNumber = 1;

        data.value.splice(0);
        pageNumber.value = defaultPageNumber;
        loadMore();
        // console.log(data.value)
    }

    async function loadMore() {
        if(loading.value || !hasMoreData.value) return; // Check if already loading or no more data
        loading.value = true;
        console.log('loading more data');
        try {
            const response = await axios.get(route, {
                params: {
                    page: pageNumber.value,
                    per_page: pageSize.value,
                    column: columnOrder.value,
                    direction: columnDirection.value,
                    search: searchValue.value
                }
            });
            data.value = data.value.concat(response.data.data);
            pageNumber.value += 1;
            // Update hasMoreData based on the response
            // This is an example, adjust according to your API response structure
            hasMoreData.value = response.data.data.length === pageSize.value;
        } catch (err) {
            error.value = err;
        } finally {
            loading.value = false;
        }
    }

    onMounted(async () => {
        await loadMore();
    });

    // expose managed state as return value
    return {
        data,
        error,
        loading,
        sortColumn,
        search,
        resetTable,
        loadMore
    }
}