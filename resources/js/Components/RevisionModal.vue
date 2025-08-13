<template>
    <div class="flex items-center space-x-2" v-show="hasRevision">
        <div class="relative inline-block text-left">
            <template v-if="this.$page.props.auth.user.usr_level === 1">
                <h1 class="chart-title text-right ml-4 mr-6 px-3 py-2" style="color:black; font-size: medium;"><font-awesome-icon icon="fa-solid fa-file-pen" color="#973030"/> For Revision</h1>
            </template>
            <template v-else>
                <div class="flex gap-2">
                    <div class="flex items-center gap-2">
                        <label for="options" class="block text-base font-medium text-gray-700">Revision:</label>
                        <select @change="getRevisionHistory" id="options" v-model="selectedRevision" name="options" class="mt-1 block w-16 px-3 py-2 text-sm border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none">
                            <option value="0">0</option>
                            <option v-for="num in  generateNumbers(1, totalRevisions)" :key="num" :value="num">
                                {{ num }}
                            </option>
                        </select>
                    </div>
                    <!-- <button @click="viewRevModal()" class="text-start text-sm inline-flex justify-center w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-cyan-800 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-100 focus:ring-indigo-500 appearance-none"> -->
                        <button @click="viewRevModal()" class="inline-flex items-center justify-center w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-cyan-800 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-100 focus:ring-indigo-500">
                            <font-awesome-icon class="w-4 h-4" icon="fa-solid fa-clock-rotate-left"/>
                        </button>
                </div>
            </template>
        </div>
    </div>

    <Modal :show="isOpen">
        <div class="rounded-pnl sm\:max-w-4xl">
            <div>
                <div>
                    <p class="font-bold rounded-t-md modal-title px-5 pt-5 pb-3 flex justify-between">
                        Revision History
                        <button @click="closeModal()" class="never-disable">
                            <div>
                                <font-awesome-icon icon="fa-solid fa-xmark" class="text-xl rounded-full"
                                    style="color: #000" />
                            </div>
                        </button>
                    </p>
                </div>
            </div>
            <!-- form -->
            <div class="m-3 text-gray-700">
                <div class="border-b border-gray-400"></div>
                <p class="note-lbl mt-3 mb-3">
                    The revision history is listed as individual items, starting with the most recent.
                </p>

                <div class="flex items-center gap-2">
                    <label for="options" class="block text-base font-medium text-gray-700">Revision:</label>
                    <select @change="getRevisionHistory" id="options" v-model="selectedRevision" name="options" class="mt-1 block w-16 px-3 py-2 text-sm border border-gray-300 bg-white rounded-lg shadow-sm focus:outline-none">
                        <option value="0">0</option>
                        <option v-for="num in  generateNumbers(1, totalRevisions)" :key="num" :value="num">
                            {{ num }}
                        </option>
                    </select>
                </div>
                <!-- Display revisions grouped by log_module and log_usr_id -->
                <div v-for="(logs, revNo) in isspRevisions" :key="revNo" class="mb-6">
                    <!-- Collapsible Panel for Revision Number -->
                    <div class="mb-2">
                        <!-- Collapsible Panel Header (Revision Number) -->
                        <!-- <div @click="toggleCollapse(revNo)" class="flex items-center cursor-pointer p-2 bg-cyan-700 text-white rounded-lg"> -->
                            <!-- Revision Number -->
                            <!-- <h4 class="font-semibold text-base"><font-awesome-icon icon="fa-solid fa-clock-rotate-left" color="white"/> Revision {{ revNo }}.0</h4> -->
                            <!-- <h4 class="font-semibold text-base"><font-awesome-icon icon="fa-solid fa-clock-rotate-left" color="white"/> Revision {{ revNo }}</h4> -->
                            <!-- Toggle Icon -->
                            <!-- <svg v-if="isCollapsed(revNo)" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5 ml-auto">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                            <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5 ml-auto">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                            </svg>
                        </div> -->

                        <!-- Collapsible Content (Date Groups) -->
                        <!-- <div v-show="!collapsed[revNo]" class="bg-gray-100 p-4 rounded-lg"> -->
                            <!-- Iterate through date groups under each revision number -->
                            <!-- <div v-for="(logModules, date) in dateGroups" :key="date" class="mb-4"> -->
                            <!-- <div v-for="(logModules, date) in dateGroups" :key="date" class="mb-4"> -->
                                <!-- Date Header -->
                                <div class="flex items-center justify-center mt-2 mb-2">
                                    <!-- Left Line -->
                                    <!-- <div class="flex-grow border-t border-gray-300 mr-2"></div> -->

                                    <!-- Date -->
                                    <!-- <h5 class="font-semibold text-sm">{{ formatDate(date) }}</h5> -->

                                    <!-- Right Line -->
                                    <!-- <div class="flex-grow border-t border-gray-300 ml-2"></div> -->
                                </div>
                                <table class="w-full">
                                    <colgroup>
                                        <col width="15%">
                                        <col width="15%">
                                        <col width="30%">
                                        <col width="40%">
                                    </colgroup>
                                    <thead>
                                        <tr class="bg-gray-200 text-sm">
                                            <th class="border px-2 py-2">Date</th>
                                            <th class="border px-2 py-2">User</th>
                                            <th class="border px-2 py-2">Section</th>
                                            <th class="border px-2 py-2">Action</th>
                                            <!-- <th class="border px-2 py-2">Activity</th> -->
                                            <!-- <th class="border px-2 py-2">New Value</th>
                                            <th class="border px-2 py-2">Old Value</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Iterate through log modules under each date -->
                                        <!-- <tr v-for="(dateGroup, logModule) in logModules" class="mb-2 mt-1 mx-4 overflow-auto scrlbr-size rounded-lg"> -->
                                        <!-- <div v-for="(dateGroup, logModule) in logModules" :key="logModule" class="mb-2 mt-1 mx-4 overflow-auto scrlbr-size rounded-lg"> -->
                                            <!-- Module Name -->
                                            <!-- <h3 class="revision-lbl text-md mt-2">{{ logModule }}</h3> -->

                                            <!-- Iterate through users under each module -->
                                            <!-- <div v-for="(userGroup, userId) in dateGroup" :key="userId" class="flex ml-2 mb-2 mt-2"> -->
                                                <!-- User Profile -->
                                                <!-- <div class="flex items-center space-x-4">
                                                    <div class="flex flex-col items-center">
                                                        <img :src="showImage(userGroup.usr_photo)" alt="User Image" class="w-10 h-10 rounded-full" />
                                                        <span class="text-xs font-semibold">{{ userGroup.usr_fname }}</span>
                                                    </div>
                                                </div> -->

                                                <!-- User Logs -->
                                                <!-- <div> -->
                                                    <!-- <ul class="list-disc pl-4 ml-2">
                                                        <li>
                                                            <span class="text-sm">Added/Updated details on the following data as shown below:</span>
                                                        </li>
                                                    </ul> -->
                                                            <tr v-for="(item, index) in logs" :key="index" class="text-sm">
                                                                <td class="text-xs border px-2 py-2">{{ formatDate(item.log_date) }} {{ formatTime(item.log_date) }}</td>
                                                                <td class="text-xs border px-2 py-2">{{ item.usr_fname }} {{ item.usr_lname }}</td>
                                                                <td class="text-xs border px-2 py-2">{{ item.log_module }}</td>
                                                                <td class="text-xs border px-2 py-2" v-html="item.log_action"></td>




                                                                <!-- <template v-if="log.log_action == 'Update'">
                                                                    <td class="border px-2 py-2">Updated field: {{ log.log_mod_field }}</td>
                                                                    <template v-if="isSpecialModule(log.log_module)">
                                                                        <td class="border px-2 py-2">
                                                                            <img :src="showUploadedImage(log.log_new_value)" alt="New Image" class="w-20 h-16 rounded-md" />
                                                                        </td>
                                                                        <td class="border px-2 py-2">
                                                                            <img :src="showUploadedImage(log.log_old_value)" alt="Old Image" class="w-20 h-16 rounded-md" />
                                                                        </td>
                                                                    </template>
                                                                    <template v-else>
                                                                        <td class="border px-2 py-2" v-html="log.log_new_value"></td>
                                                                        <td class="border px-2 py-2" v-html="log.log_old_value"></td>
                                                                    </template>
                                                                </template>
                                                                <template v-else>
                                                                    <td class="border px-2 py-2" colspan="3" v-html="log.log_action"></td>
                                                                </template> -->
                                                            </tr>
                                                <!-- </div> -->
                                            <!-- </div> -->
                                            <tr>
                                                <td colspan="4" class="py-0 border-0">
                                                    <hr class="my-4" />
                                                </td>
                                            </tr>
                                        <!-- </tr> -->
                                    </tbody>
                                </table>
                            <!-- </div> -->
                        <!-- </div> -->
                    </div>
                </div>
            </div>
        </div>
    </Modal>
    <!-- loading screen -->
    <div v-if="isLoading == true" class = "loading-screen">
        <div class="loadingio-spinner-ellipsis-2by998twmg8"><div class="ldio-yzaezf3dcmj">
            <div></div><div></div><div></div><div></div><div></div>
        </div></div>
    </div>
</template>

  <script>
    import { inject } from 'vue';
    import { mapGetters, mapActions, mapState } from 'vuex';
    import Modal from "./Modal.vue";

    export default {
        components: {
            Modal,
        },
        props: { section : String },
        data() {
            return {
                isspRevisions: [],
                //selected calendar year
                startCY: null,
                endCY: null,
                totalRevisions: 0,
                selectedRevision: 0,
                latestRevision: '',
                isspStatus: '',

                //ict categories
                ict_proj_cat: 1,
                res_req_cat: 1,

                //selected agency for admin account
                initialAgencyID: 0,
                hasRevision: false,
                isOpen: false,
                isLoading: true,
                collapsed: {}
            };
        },
        mounted(){
            this.getSelCY();
            this.getSelAgency();
            this.fetchRevisions();
        },
        computed: {
            //listen to year changes from the side menu (agency and cycle years)
            ...mapGetters('year', ['startYear', 'endYear']),
            ...mapGetters('agency', ['agencyID']),
            ...mapGetters('category_data', ['latICTCategory', 'latResReqCategory']),
            ...mapGetters('revision_data', ['isTabClicked', 'isspStatus', 'latRevNo']),
        },
        methods: {
            ...mapActions("revision_data", ["fetchRevisionData", "fetchAllRevisionData", "storeLatestRevisionNo"]),
            ...mapActions('sel_version', ['updateSelectedVersion']),


            getSelCY() {
                const globalState = inject('globalState');
                this.startCY = globalState.globalStartCY;
                this.endCY = globalState.globalEndCY;
            },
            getSelAgency() {
                const globalStateAgency = inject('globalStateAgency');
                this.initialAgencyID = globalStateAgency.globalAgencyID;
            },
            getCSRFToken() {
                return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
            },
            viewRevModal(){
                this.isOpen = true;
                //console.log(localStorage.getItem("versionNo"));
                this.fetchRevisions();
            },
            closeModal(){
                this.isOpen = false;
                // this.latestRevision = '';
            },
            showImage(image){
                return image ? '/storage/user_photos/' + image : '/storage/user_photos/default-avatar.png';
            },
            generateNumbers(start, end) {
            let numbers = [];
            for (let i = start; i <= end; i ++) {
                numbers.push(i);
            }
            return numbers;
            },
            // Function to toggle the collapse state of a revision number
            toggleCollapse(revNo) {
                // Directly modify the collapsed state using Vue's reactivity system
                this.collapsed[revNo] = !this.collapsed[revNo];
            },
            // Function to check if a revision number is collapsed
            isCollapsed(revNo) {
                return this.collapsed[revNo] || false;  // Default to false if not defined
            },
            showUploadedImage(image){
                return image ? '/storage/file_uploads/' + image : 'https://www.flaticon.com/free-icons/image-comics';
            },
            isSpecialModule(logModule) {
                const specialModules = [
                    'IS Interface',
                    'Network Layout',
                    'ICT Organizational Structure',
                    'Proposed ICT Org. Structure',
                    'Replacement ICT Org. Structure'
                ];
                return specialModules.includes(logModule);
            },
            async fetchRevisions(){
                // console.log('section: ',this.section);
                this.isLoading = true;
                this.isspRevisions = [];
                try{
                    const startYear = (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY  : new Date().getFullYear();
                    const endYear = (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY  : new Date().getFullYear();
                    const selectedTab = localStorage.getItem("versionNo");
                    // console.log("🚀 ~ fetchRevisions ~ selectedTab:", selectedTab)
                    const sspID = 0;
                    const agency = ('agencyID', (this.agencyID > 0) ? this.agencyID : this.initialAgencyID);
                    axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();

                    let response;

                    if(this.latestRevision == ''){
                        response = await axios.get('/get-revisions/' + this.section + '/' + agency + '/' + startYear + '/' + endYear + '/' + selectedTab + '/' + sspID);
                    }else{
                        let revisionNo = this.selectedRevision;
                        response = await axios.get('/get-revisions/' + this.section + '/' + agency + '/' + startYear + '/' + endYear + '/' + selectedTab + '/' + sspID + '/' + revisionNo);
                    }

                    // store all revisions globally
                    await this.fetchAllRevisionData({
                        section: selectedTab,
                        agency: agency,
                        startYear: startYear,
                        endYear: endYear,
                        selectedTab: selectedTab,
                        sspID: sspID,
                    });


                    //check array result
                    if (response.data && typeof response.data === 'object' && Object.keys(response.data).length > 0) {
                        this.isspRevisions = response.data;
                        // console.log(this.isspRevisions);
                        const key = Object.keys(response.data)[0]; // Get the first key dynamically

                        // set value of latest revision number in select element
                        if(this.latestRevision == ''){
                            this.latestRevision = key;
                            this.totalRevisions  = key; // store lastest revision number
                        }

                        this.selectedRevision = key;
                        this.updateSelectedVersion(this.selectedRevision);

                        if(key > 0){
                            this.hasRevision = true;
                            this.storeLatestRevisionNo({
                                latRevNo : this.selectedRevision
                            });
                        }else{
                            this.storeLatestRevisionNo({
                                latRevNo : ''
                            });
                        }

                    } else {
                        this.isspRevisions = [];
                        this.hasRevision = false;
                        this.selectedRevision = '';

                        this.storeLatestRevisionNo({
                            latRevNo : ''
                        });

                        this.updateSelectedVersion(this.selectedRevision);
                        console.log('Unexpected response format', response.data);
                    }

                    console.log('Revision No:' + this.latRevNo + ' | Category: ' + this.latICTCategory);
                }catch (error) {
                    console.error('Error fetching data:', error);
                }finally {
                    // Ensure the loading indicator is hidden after the minimum display time
                    await new Promise(resolve => setTimeout(resolve, 1000));
                    this.isLoading = false;
                }
            },
            async getRevisionHistory(event){
                let revisionNo = event.target.value;
                this.updateSelectedVersion(revisionNo);
                this.storeLatestRevisionNo({
                    latRevNo : revisionNo
                });
                this.isLoading = true;
                this.isspRevisions = [];
                try{
                    const startYear = (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY  : new Date().getFullYear();
                    const endYear = (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY  : new Date().getFullYear();
                    const agency = ('agencyID', (this.agencyID > 0) ? this.agencyID : this.initialAgencyID);
                    const selectedTab = localStorage.getItem("versionNo");
                    const sspID = 0;
                    axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();

                    //Check for ICT Project / Resource requirements category
                    var ict_category = (selectedTab == 'ICT Projects') ? this.latICTCategory : (selectedTab == 'Resource Requirements') ? this.latResReqCategory  : 0;

                    // const response = await axios.get('/get-revisions/' + this.section + '/' + agency + '/' + startYear + '/' + endYear + '/' + selectedTab + '/' + sspID + '/' + revisionNo);
                    const response = await axios.get('/get-revisions/' + selectedTab + '/' + agency + '/' + startYear + '/' + endYear + '/' + selectedTab + '/' + sspID + '/' + revisionNo);
                    // console.log("🚀 ~ getRevisionHistory ~ response:", response)

                    console.log('Revision No:' + this.latRevNo + ' | Category: ' + this.latResReqCategory);

                    await this.fetchRevisionData({
                        section: selectedTab,
                        agency: agency,
                        startYear: startYear,
                        endYear: endYear,
                        selectedTab: selectedTab,
                        sspID: sspID,
                        revNo : revisionNo,
                        sel_ict_category : ict_category
                    });

                    //check array result
                    if (response.data && typeof response.data === 'object' && Object.keys(response.data).length > 0) {
                        // this.isspRevisions = this.selectedRevision > 0 ? response.data : [];
                        this.isspRevisions = response.data;
                        this.hasRevision = true;
                    } else {
                        this.isspRevisions = [];
                        this.hasRevision = false;
                        console.log('Unexpected response format', response.data);
                    }
                    //console.log(this.isspRevisions);
                    //this.hasRevision = this.isspRevisions.length > 0 ? true : false;
                }catch (error) {
                    console.error('Error fetching data:', error);
                }finally {
                    // Ensure the loading indicator is hidden after the minimum display time
                    await new Promise(resolve => setTimeout(resolve, 1000));
                    this.isLoading = false;
                }
            },
            formatDate(date) {
                const optionsDate = { year: 'numeric', month: 'short', day: 'numeric' };

                const formattedDate = new Date(date).toLocaleDateString('en-US', optionsDate);

                return `${formattedDate}`;
            },
            formatTime(date) {
                const optionsTime = { hour: 'numeric', minute: 'numeric', hour12: true };

                const formattedTime = new Date(date).toLocaleTimeString('en-US', optionsTime);

                return `${formattedTime}`;
            },
            checkYears() {
                this.fetchRevisions();
            },
            //function to be call if agency changes
            checkAgency() {
                this.fetchRevisions();
            },
        },
        watch: {
            startYear: 'checkYears',
            endYear: 'checkYears',
            agencyID: 'checkAgency',
            isTabClicked(newValue) {
                // console.log("🚀 ~ isTabClicked ~ newValue:", newValue)
                this.selectedRevision = this.latestRevision;
                this.fetchRevisions();
            },
        },
    };
  </script>
