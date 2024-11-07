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
        <div class="rounded-pnl sm\:max-w-4xl overflow-auto">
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
                <div class="border-b border-gray-400"> </div>

            </div>
        </div>
    </Modal>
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
                hasRevision: true,
                isOpen: false,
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
            async fetchRevisions(){
                try {
                    const startYear = (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY  : new Date().getFullYear();
                    const endYear = (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY  : new Date().getFullYear();
                    const agency = ('agencyID', (this.agencyID > 0) ? this.agencyID : this.initialAgencyID);
                    const selectedTab = localStorage.getItem("versionNo");
                    axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                    const response = await axios.get('/get-revisions/' + agency + '/' + startYear + '/' + endYear + '/' + selectedTab);
                    // Check if versions exist
                    if(response.data.length > 0){
                        this.isspRevisions = response.data;
                        //Display the revised data here
                        //console.log(this.isspRevisions);
                        this.hasRevision = true;
                    }else{
                        this.isspRevisions = [];
                        this.hasRevision = false;
                    }
                    //this.hasRevision = this.isspRevisions.length > 0 ? true : false;
                }catch (error) {
                    console.error('Error fetching data:', error);
                }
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