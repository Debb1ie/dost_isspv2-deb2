<template>
    <div class="px-8 version-pd" v-show="hasRevision">
        <div class="relative inline-block text-left">
            <button @click="viewRevModal()" class="text-start text-sm inline-flex justify-center w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-cyan-800 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-100 focus:ring-indigo-500 appearance-none">
                <font-awesome-icon icon="fa-solid fa-clock-rotate-left"/>
                Revision History
            </button>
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
                <p class="note-lbl mt-3">
                    The revision history is listed as individual items, starting with the most recent. 
                </p>
                <!-- Display revisions grouped by log_module and log_usr_id -->
                <div v-for="(logModules, date) in isspRevisions" :key="date" class="mb-4">
                    <!-- Date Header -->
                    <div class="flex items-center justify-center mt-2 mb-2">
                        <!-- Left Line -->
                        <div class="flex-grow border-t border-gray-300 mr-2"></div> <!-- Line to the left -->
                                    
                        <!-- Date -->
                        <h5 class="font-semibold text-sm">{{ formatDate(date) }}</h5>
                        
                        <!-- Right Line -->
                        <div class="flex-grow border-t border-gray-300 ml-2"></div> <!-- Line to the right -->
                    </div>
                    <!-- Iterate through each date group within a logModule -->
                    <div v-for="(dateGroup, logModule) in logModules" :key="logModule" class="mb-2 mt-1 mx-4 overflow-auto scrlbr-size rounded-lg">
                        <!-- Module Name -->
                        <h3 class="revision-lbl text-md mt-2">{{ logModule }}</h3>
                        <!-- Iterate through users for that date -->
                        <div v-for="(userGroup, userId) in dateGroup" :key="userId" class="flex ml-2 mb-2 mt-2">
                            <!-- Profile Image and User's Name -->
                            <div class="flex items-center space-x-4">
                                <!-- Profile Image & User Name -->
                                <div class="relative flex items-center">
                                    <div class="flex flex-col items-center">
                                        <img :src="showImage(userGroup.usr_photo)" alt="User Image" class="w-10 h-10 rounded-full" />
                                        <span class="text-xs font-semibold">{{ userGroup.usr_fname }}</span>
                                    </div>
                                </div>
                                <!-- Vertical Line Between Users, Only Show Between Users -->
                                <div v-if="index < userGroup.length - 1" class="border-l-2 border-gray-300 h-12"></div> <!-- Vertical line -->
                            </div>
                            <!-- User Logs for the Date -->
                            <div>
                                <ul class="list-disc pl-4 ml-2">
                                    <li>
                                        <span class="text-sm">Added/Updated details on the following data as shown below:</span>
                                    </li>
                                </ul>
                                 <!-- Correct table structure -->
                                <table class="w-full ml-4">
                                    <thead>
                                        <tr class="bg-gray-200 text-sm">
                                            <th class="border px-2 py-2">Time</th>
                                            <th class="border px-2 py-2">Activity</th>
                                            <th class="border px-2 py-2">New Value</th>
                                            <th class="border px-2 py-2">Old Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Loop over user logs directly in <tr> -->
                                        <tr v-for="(log, index) in userGroup.logs" :key="index" class="text-sm">
                                            <td class="text-xs border px-2 py-2">{{ formatTime(log.log_date) }}</td>
                                            <template v-if="log.log_action == 'Update'">
                                                <td class="border px-2 py-2">Updated field: {{ log.log_mod_field }}</td>
                                                <!-- Check if log_module matches specific values -->
                                                <template v-if="isSpecialModule(log.log_module)">
                                                    <td class="border px-2 py-2">
                                                        <img :src="showUploadedImage(log.log_new_value)" alt="New Image" class="w-14 h-14 rounded-md" />
                                                    </td>
                                                    <td class="border px-2 py-2">
                                                        <img :src="showUploadedImage(log.log_old_value)" alt="Old Image" class="w-14 h-14 rounded-md" />
                                                    </td>
                                                </template>
                                                <!-- If log_module does not match, show the raw new/old values -->
                                                <template v-else>
                                                    <td class="border px-2 py-2" v-html="log.log_new_value"></td>
                                                    <td class="border px-2 py-2" v-html="log.log_old_value"></td>
                                                </template>  
                                            </template>
                                            <template v-else>
                                                <td class="border px-2 py-2" colspan="3" v-html="log.log_action"></td>
                                            </template>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Line Break for Separation between Date Groups -->
                        <hr class="my-4" />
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
    import { mapGetters } from 'vuex';
    import Modal from "./Modal.vue";
    
    export default {
        components: {
            Modal,
        },
        data() {
            return {
                isspRevisions: [],
                //selected calendar year
                startCY: null,
                endCY: null,

                //selected agency for admin account
                initialAgencyID: 0,
                hasRevision: false,
                isOpen: false,
                isLoading: true,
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
            ...mapGetters('agency', ['agencyID'])
        },
        methods: {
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
            },
            showImage(image){
                return image ? '/storage/user_photos/' + image : '/storage/user_photos/default-avatar.png';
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
                this.isLoading = true;
                this.isspRevisions = [];
                try{
                    const startYear = (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY  : new Date().getFullYear();
                    const endYear = (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY  : new Date().getFullYear();
                    const agency = ('agencyID', (this.agencyID > 0) ? this.agencyID : this.initialAgencyID);
                    const selectedTab = localStorage.getItem("versionNo");
                    axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                    const response = await axios.get('/get-revisions/' + agency + '/' + startYear + '/' + endYear + '/' + selectedTab);
                    //console.log(response.data);
                    //check array result
                    if (response.data && typeof response.data === 'object' && Object.keys(response.data).length > 0) {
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
        },
    };
  </script>