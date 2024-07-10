import { ref, onMounted } from 'vue'

// by convention, composable function names start with "use"
export function useTableData(route, defaultOrderBy = 'id') { 
    // state encapsulated and managed by the composable
    const data = ref([]);
    const error = ref(null);
    const pageNumber = ref(1)
    const pageSize = ref(10)
    const columnOrder = ref(defaultOrderBy)
    const columnDirection = ref('asc')
    const searchValue = ref('')

    function sortColumn(column, direction) {
        // sort data by column
        columnOrder.value = column;
        columnDirection.value = direction;
        reset();
    }

    function search(value){
        searchValue.value = value;
        reset();
    }

    function reset(){
        data.value = [];
        pageNumber.value = 1;
        pageSize.value = 10;
        loadMore();
    }

    function loadMore() {
        axios.get(route, {
            params: {
                page: pageNumber.value,
                per_page: pageSize.value,
                column: columnOrder.value,
                direction: columnDirection.value,
                search: searchValue.value
            }
        }).then(response => {
            data.value = data.value.concat(response.data.data);
            pageNumber.value = response.data.current_page + 1;
        }).then(error => {
            error.value = error;
        });
    }

    onMounted(() => {
        loadMore();
    });

    // expose managed state as return value
    return {
        data,
        error,
        sortColumn,
        search,
        reset,
        loadMore
    }
}