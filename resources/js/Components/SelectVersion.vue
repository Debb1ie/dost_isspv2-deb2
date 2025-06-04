<template>
    <div class="px-8 version-pd" v-show="hasVersions">
        <div class="relative inline-block text-left">
            <select @change="onChange" v-model="selectedVersion" style="padding-right: 2rem;" class="text-start inline-flex justify-center w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-cyan-800 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-100 focus:ring-indigo-500 appearance-none">
                <option v-for="version in isspVersions" :key="version.value" :value="version.value">
                    {{ 'Version ' + version.value + '.0' }}
                </option>
            </select>
        </div>
    </div>
  </template>
  
  <script>
  import { inject } from 'vue';
  import { mapActions, mapGetters } from 'vuex';
  
  export default {
    data() {
      return {
        selectedVersion: '',
        isspVersions: [],
        //selected calendar year
        startCY: null,
        endCY: null,

        //selected agency for admin account
        initialAgencyID: 0,
        hasVersions: false,
      };
    },
    mounted(){
        this.getSelCY();
        this.getSelAgency();
        this.fetchVersions();
    },
    computed: {
        //listen to year changes from the side menu (agency and cycle years)
        ...mapGetters('year', ['startYear', 'endYear']),
        ...mapGetters('agency', ['agencyID'])
    },
    methods: {
        ...mapActions('sel_version', ['updateSelectedVersion']),
        onChange() {
            this.updateSelectedVersion(this.selectedVersion);
            localStorage.setItem("versionNo", this.selectedVersion);
        },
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
        async fetchVersions(){
            try {
                const startYear = (this.startYear > 0) ? this.startYear : (this.startCY > 0) ? this.startCY  : new Date().getFullYear();
                const endYear = (this.endYear > 0) ? this.endYear : (this.endCY > 0) ? this.endCY  : new Date().getFullYear();
                const agency = ('agencyID', (this.agencyID > 0) ? this.agencyID : this.initialAgencyID);
                axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
                const response = await axios.get('/get-versions/' + agency + '/' + startYear + '/' + endYear);
                // Check if versions exist
                if(response.data.length > 0){
                    this.isspVersions = response.data.map(item => ({
                        value: item.ssp_version
                    }));
                    // Set the first version as the selected value
                    this.selectedVersion = this.isspVersions[0].value;
                }else{
                    this.isspVersions = [];
                    this.selectedVersion = 0;
                }
                localStorage.setItem("versionNo", this.selectedVersion);
                this.updateSelectedVersion(this.selectedVersion);
                this.hasVersions = this.isspVersions.length > 0 ? true : false;
                //console.log(this.selectedVersion);
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        },
        checkYears() {
            this.fetchVersions();
        },
        //function to be call if agency changes
        checkAgency() {
            this.fetchVersions();
        },
    },
    watch: {
        startYear: 'checkYears',
        endYear: 'checkYears',
        agencyID: 'checkAgency',
    },
  };
  </script>