// CODE BELOW CAN ONLY WORK IF THE BACKEND IS ALSO CONFIGURED TO SEND A PAGINATED DATA


// to import:
//import { vInfiniteScroll } from '@vueuse/components' --- if using infinite scroll
// import { useTableData } from "../composables/tables.js";
// export default {
// setup(){
//     const yourTableName  = useTableData('/route-to-get-data', 'order by column - can be null');
//     return {yourTableName};
// },
// directives: { --- if using infinite scroll
//     'infinite-scroll': vInfiniteScroll
// },
// };

// to use in table(iterate over data) sample:
// <tr v-for="(row,index) in yourTableName.data.value" :key="row.fnd_id">
//    <td>{{row.column}}</td>
// </tr>

//or
//<draggable v-model="yourTableName.data.value"  @end="updateProjRank" >
//
// you usually use draggable because you need to update the ranks
// just do this sample function 
// async updateProjRank() {
//     try {
//         //get table rows from ICT Projects
//         const tableRowValues = this.YOURTABLENAME.data.value.map((row, index) => ({
//             ranking: index + 1,
//             prj_id: row.prj_id,
//         }));
//         const formData = new FormData();
//         formData.append('type', 'ict_project');
//         formData.append('tableDataProj', JSON.stringify(tableRowValues));
//         const response = await axios.post('/update-rank', formData, {
//             headers: {
//                 'Content-Type': 'multipart/form-data',
//                 "X-CSRF-TOKEN": this.getCSRFToken(),
//             }
//         });
//         if (response.data.status === 'success') {
//             const msg = document.getElementById('msg-rank');
//             const currentDateTime = this.getCurrentDateTime();
//             msg.innerText = `***Successfully updated Ranking as of: ${currentDateTime}***`;
//             msg.style.display = 'block'; // Ensure the message is visible
//             this.getICTProjects();
//             this.hideMessageAfterDelay(msg, 3000); // Hide the message after 5 seconds
//         }
//     } catch (error) {
//         console.error('There was a problem with the fetch operation:', error);
//     }
// }


// things to change:
// sortColumn calls -- yourTableName.sortColumn('column_name')
// search calls -- yourTableName.search(v-model-variable)
// addNew/delete rows -- yourTableName.resetTable()
// infnite scroll(if applicable) -- wrap in a div that is scrollable sample:
//<div class = "max-h-[500px] overflow-y-auto mb-6 mr-6 " v-infinite-scroll="yourTableName.loadMore">
//    <table class="w-full"><tr forloop></tr></table>
//</div>
// edit_data(call for clicking the row) --- const record = this.yourTableName.data.value[index];
// if you have any additional functionality to reset the table, do that too -- just call yourTableName.resetTable()


// if you are using vuex to manipulate the data, and you are watching changes;
// you either need to use the changeRoute function - if the variables are embedded
// or use the customParameters function - if the variables are not embedded

// it seems that to watch years changes in vuex, most pages: are doing this function
// if using vuex you need to use the use useStore of vuex
// import { useStore } from 'vuex'
// const store = useStore();
// const sampleData = computed(() => store.getters['parent/ChildToget']);
// const yourTableName = useTableData('/get-is-list' + '/' sampleData, 'fnd_id');

// checkYears() { ---- watch the vuex changes, and call a function like this one
//     if (this.startYear && this.endYear) {
//  --tableName       yourTableName.changeRoute("/get-is-list/" + this.startYear + "/" + this.endYear);
//  --tableName      yourTableName.changeRoute("/get-dbreq-list/" + this.startYear + "/" + this.endYear);
//     }
// }
// watch: {
//     startYear: 'checkYears',
//     endYear: 'checkYears',
// },

// TO ADD ADDITIONAL PARAMS use
// customParameters({ key: value }) --- yourTableName.customParameters({ category: value}) -- this will automaticall reset the table load data
// YOU HAVE TO CONFIGURE THE BACKEND TO ACCEPT/CONSIDER THE ADDITIONAL PARAMS 
// if we follow the example above it will be received in the backend like this
// $category = $request->input('category', 1); -- this will default to 1 if not provided


//- I was thinking of adding an easy to implement additional params, (like make it accept what columns are to search for and what is the value),
// but that looks too risky/prone to injection
import { ref, onMounted } from 'vue'

// by convention, composable function names start with "use"
export function useTableData(route, defaultOrderBy = null) { 
    // state encapsulated and managed by the composable
    const data = ref([]);
    const error = ref(null);
    const pageNumber = ref(1);
    const pageSize = ref(100);
    const columnOrder = ref(defaultOrderBy);
    const columnDirection = ref('asc');
    const searchValue = ref('');
    const loading = ref(false);
    const hasMoreData = ref(true);
    const loading_stat = ref('');
    let routConst = route;
    let debounceTimeout;
    let checker = ref(true);

    // if you want to add more params
    const additionalParams = ref({});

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
        if (value === '') {
            loading_stat.value = '';
        }else{
            loading_stat.value = 'Loading data...';
        }
        //console.log(loading_stat.value);
        resetTable();
    }

    async function resetTable() {
        clearTimeout(debounceTimeout);
        debounceTimeout = setTimeout(() => {
            const defaultPageNumber = 1;
            const defaultHasMoreData = true;
            const defaultLoading = false;

            data.value.splice(0);
            pageNumber.value = defaultPageNumber;
            hasMoreData.value = defaultHasMoreData;
            loading.value = defaultLoading;
            loadMore(true);
        }, 500); // Adjust the debounce delay as needed
    }


    async function loadMore(isReset = false) {
        if(loading.value || !hasMoreData.value) return; // Check if already loading or no more data
            loading.value = true;
            checker.value = true;
        try {
            const response = await axios.get(routConst, {
                params: {
                    page: pageNumber.value,
                    per_page: pageSize.value,
                    column: columnOrder.value,
                    direction: columnDirection.value,
                    search: searchValue.value,
                    ...additionalParams.value
                }
            });
            const responseData = response.data.data || response.data;
            if (isReset) {
                data.value = responseData;
            } else {
                data.value = data.value.concat(responseData);
            }
            pageNumber.value += 1;

            // Adjust the hasMoreData check based on the actual data structure
            hasMoreData.value = Array.isArray(responseData) && responseData.length === pageSize.value;
            //console.log(data.value);
            if (loading.value && data.value.length === 0) {
                checker.value = false;
            }
            // const newRecords = response.data.data || response.data;
            // // If searchValue is empty, reset data.value to newRecords
            // if (searchValue.value === '') {
            //     //data.value = newRecords;
            //     data.value = data.value.concat(newRecords);
            // } else {
            //     // Filter out duplicates based on a unique identifier (e.g., id)
            //     const uniqueIds = new Set(data.value.map(item => item.id));
            //     const filteredRecords = newRecords.filter(item => !uniqueIds.has(item.id));

            //     // Merge filtered new records with existing data
            //     data.value = [...data.value, ...filteredRecords];
            //     //data.value = data.value.concat(newRecords);
            // }
            // pageNumber.value += 1;
            // // Determine if there's more data to load
            // hasMoreData.value = Array.isArray(newRecords) && newRecords.length === pageSize.value;
            // console.log(data.value);
        } catch (err) {
            error.value = err;
        } finally {
            loading.value = false;
            checker.value = false;
        } 
    }

    function changeRoute (newRoute){
        routConst = newRoute;
        resetTable();
    }
    // Params are { key: value}
    async function customParameters(params) {
        additionalParams.value = params;
        checker.value = false;
        await resetTable();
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
        loadMore,
        changeRoute,
        customParameters,
        checker,
        loading_stat
    }
}