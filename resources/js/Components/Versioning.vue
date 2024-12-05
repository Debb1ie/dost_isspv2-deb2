 <template>
   <div class="px-8 version-pd" v-show="hasVersions">
        <div ref="focusableDiv">
            <div class="relative inline-block text-left">
                <button
                    @click="toggleDropdown"
                    class="text-start inline-flex justify-center w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-cyan-800 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-100 focus:ring-indigo-500"
                >{{ 'Version ' + buttonText + '.0' }}
                    <svg class="-mr-1 ml-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06 0L10 10.64l3.71-3.43a.75.75 0 111.04 1.08l-4.25 3.88a.75.75 0 01-1.04 0l-4.25-3.88a.75.75 0 010-1.08z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div v-if="isDropdownOpen" class="absolute text-center max-100 right-0 z-10 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical">
                    <div class="py-1" role="none">
                        <template v-if="isspVersions" v-for="version in isspVersions" :key="version.value">
                            <a v-if="buttonText != version.value" class="block px-4 py-2 text-sm text-cyan-700 hover:bg-gray-200 cursor-pointer"  
                            @click="filterVersion(version.value)">{{  version.value + '.0' }}</a>
                        </template>
                        <template v-else>
                            <a href="#" class="block px-4 py-2 text-sm text-cyan-700 hover:bg-gray-200">No data to display.</a>
                        </template> 
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { inject } from 'vue';
import { mapActions, mapGetters } from 'vuex';

export default {
    data() {
        return {
            isDropdownOpen: false,
            selectedVersion: 0,
            buttonText: '',
            isspVersions: [],
            globalStateVersion: inject('globalStateVersion'),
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
        const versionNo = localStorage.getItem("versionNo");
        if (versionNo) {
            // Use the retrieved value
            this.buttonText = versionNo;
            this.globalStateVersion.globalVersionNo = versionNo;
            this.selectedVersion = versionNo;
            // Perform actions based on the value
        }
        //hide dropdown on click outside of the agency filter
        document.addEventListener('click', this.handleClickOutside);
    },
    beforeDestroy() {
        document.addEventListener('click', this.handleClickOutside);
    },
    computed: {
        ...mapGetters('isp_version', ['versionNo']),
        //listen to year changes from the side menu (agency and cycle years)
        ...mapGetters('year', ['startYear', 'endYear']),
        ...mapGetters('agency', ['agencyID'])
    },
    methods: {
        ...mapActions('isp_version', ['updateVersion']),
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
        handleClickOutside(event) {
            if (!this.$refs.focusableDiv.contains(event.target)) {
                if(this.isDropdownOpen == true){
                this.hideDropdown();
                }
            }
        },
        toggleDropdown() {
            this.isDropdownOpen = !this.isDropdownOpen;
        },
        hideDropdown() {
            this.isDropdownOpen = false;
        },
        // async fetchVersionNo(){
        //     axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
        //         await axios
        //             .get("/get-version-no")
        //             .then((res) => {
        //                 let output = res.data;

        //                 output.forEach((row) => {
        //                     this.buttonText = 'Version ' + row.ssp_version;
        //                     this.globalStateVersion.globalVersionNo = row.ssp_version;
        //                     this.selectedVersion = row.ssp_version;
        //                 });

        //             })
        //             .catch((error) => {
        //                 console.error('Error fetching IS data:', error);
        //             });
        // },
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
                    const currentVersion = this.isspVersions[0].value;
                    this.filterVersion(currentVersion);
                }else{
                    this.isspVersions = [];
                    this.buttonText = '';
                    this.globalStateVersion.globalVersionNo = 0;
                    this.selectedVersion = 0;
                    localStorage.setItem("versionNo", 0);
                }
                this.hasVersions = this.isspVersions.length > 0 ? true : false;
                //console.log(this.selectedVersion);
            } catch (error) {
                console.error('Error fetching data:', error);
            }
        },
        filterVersion(id){
            this.selectedVersion = id;
            this.buttonText = id;
            this.hideDropdown();
            
            //store initial global agency id
            this.globalStateVersion.globalVersionNo = id;
            //update initial global agency id
            this.updateVersion(id);
            //this.$store.dispatch('updateVersion', id);
            //store in local storage
            localStorage.setItem("versionNo", id);
        },
        loadValues(newVal) {
            if (newVal) {
                this.buttonText = newVal; // Update buttonText with the new version
                console.log(newVal);
            }
        },
        checkVersion() {
            if (this.versionNo) {
                this.loadValues(this.versionNo);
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
        //versionNo: 'checkVersion',
        versionNo: {
            handler(newVal) {
                this.loadValues(newVal);
            },
            immediate: true, // Optional: triggers on component mount
        },
    },
};
</script>