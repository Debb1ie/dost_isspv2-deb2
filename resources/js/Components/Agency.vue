<template>
    <div class="px-8">
        <div ref="focusableDiv">
            <button @click="toggleDropdown" class="block w-full mx-auto p-2 border-gray-300 wrap- shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-3 strong rounded-full bg-gray-300 font-extrabold text-cyan-700" id="menu-button">
                
                <div class="flex justify-between items-center px-3">
                    <div :class="{ 'text-ellipsis overflow-hidden text-nowrap w-36': buttonText.length > 10 }" :title="buttonText" class="text-start " >{{ buttonText || 'Select Agency' }}</div>
                        <div class="text-end">
                        <font-awesome-icon
                            v-if="!isDropdownOpen"
                            icon="fa-solid fa-caret-down"
                        />
                        <font-awesome-icon
                            v-if="isDropdownOpen"
                            icon="fa-solid fa-caret-up"
                        />
                    </div>
                </div>
            </button>

            <div v-if="isDropdownOpen" class="absolute left-0 right-0 z-10 mt-2 w-90vw mx-8 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                <div  class="py-1 max-h-72 overflow-y-auto" role="none">
                    <template v-if="filteredAgencies.length > 0">
                    <a
                        v-for="agency in filteredAgencies"
                        :key="agency.value"
                        class="block px-4 py-2 text-sm text-cyan-700 hover:bg-gray-200 cursor-pointer"
                        @click="filterAgency(agency.value, agency.label)"
                    >
                        {{ agency.label }}
                    </a>
                    </template>
                    <template v-else>
                    <div class="block px-4 py-2 text-sm text-gray-400 cursor-not-allowed">
                        No other agencies available
                    </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import { inject } from 'vue';
import { mapActions } from 'vuex';
import { mapGetters } from 'vuex';

export default {
  data() {

    return {
        isDropdownOpen: false,
        selectedAgencyID: 0,
        buttonText: 'Select Agency',
        agenciesOptions: [],
        globalStateAgency: inject('globalStateAgency'),
    };
  },
  mounted(){
    this.fetchAgencies();

    const agencyID = localStorage.getItem("agencyID");
    const agencyName = localStorage.getItem("agencyName");
    if (agencyID) {
      // Use the retrieved value
      this.buttonText = agencyName;
      this.globalStateAgency.globalAgencyID = agencyID;
      this.selectedAgencyID = agencyID;
      // Perform actions based on the value
    } else {
      // LocalStorage doesn't have a value (handle this case)
      this.fetchAgencyID();
    }
    //hide dropdown on click outside of the agency filter
    document.addEventListener('click', this.handleClickOutside);
  },
  beforeDestroy() {
    document.addEventListener('click', this.handleClickOutside);
  },
  computed: {
    ...mapGetters('agency', ['agencyID']),
    filteredAgencies() {
        return this.agenciesOptions.filter(
            agency => agency.value != this.selectedAgencyID
        );
    }
  },
  methods: {
    ...mapActions('agency', ['updateAgency']),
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
    async fetchAgencyID(){
        axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            await axios
                .get("/get-agency-id/")
                .then((res) => {
                    let output = res.data;

                    output.forEach((row) => {
                        this.buttonText = row.agn_name;
                        this.globalStateAgency.globalAgencyID = row.agn_id;
                        this.selectedAgencyID = row.agn_id;
                    });

                })
                .catch((error) => {
                    console.error('Error fetching IS data:', error);
                });
    },
    async fetchAgencies(){
        // --- TEMPORARY DUMMY DATA FOR TESTING ---
        // const dummyData = [
        //     { value: 101, label: 'Department of Science and Technology' },
        //     { value: 102, label: 'Philippine Council for Health Research and Development' },
        //     { value: 103, label: 'Advanced Science and Technology Institute' },
        //     { value: 104, label: 'Food and Nutrition Research Institute' },
        //     { value: 105, label: 'Forest Products Research and Development Institute' },
        //     { value: 106, label: 'Industrial Technology Development Institute' },
        //     { value: 107, label: 'Metals Industry Research and Development Center' },
        //     { value: 108, label: 'Philippine Nuclear Research Institute' },
        //     { value: 109, label: 'Philippine Textile Research Institute' },
        //     { value: 110, label: 'National Research Council of the Philippines' },
        //     { value: 111, label: 'PAGASA - Atmospheric, Geophysical & Astronomical Services' },
        //     { value: 112, label: 'PHIVOLCS - Institute of Volcanology and Seismology' },
        //     { value: 113, label: 'Science and Technology Information Institute' },
        //     { value: 114, label: 'Science Education Institute' },
        //     { value: 115, label: 'Technology Application and Promotion Institute' },
        //     { value: 116, label: 'Department of Agriculture' },
        //     { value: 117, label: 'Bureau of Plant Industry' },
        //     { value: 118, label: 'Bureau of Animal Industry' },
        //     { value: 119, label: 'Philippine Rice Research Institute' },
        //     { value: 120, label: 'Philippine Center for Postharvest Development and Mechanization' },
        //     { value: 121, label: 'Department of Information and Communications Technology' },
        //     { value: 122, label: 'National Telecommunications Commission' },
        //     { value: 123, label: 'Cybercrime Investigation and Coordinating Center' },
        //     { value: 124, label: 'Department of Health' },
        //     { value: 125, label: 'Research Institute for Tropical Medicine' },
        //     { value: 126, label: 'National Institutes of Health' },
        //     { value: 127, label: 'Department of Environment and Natural Resources' },
        //     { value: 128, label: 'Environmental Management Bureau' },
        //     { value: 129, label: 'Mines and Geosciences Bureau' },
        //     { value: 130, label: 'Ecosystems Research and Development Bureau' },
        //     { value: 131, label: 'University of the Philippines System' },
        //     { value: 132, label: 'Commission on Higher Education' },
        //     { value: 133, label: 'National Economic and Development Authority' },
        //     { value: 134, label: 'Philippine Statistics Authority' },
        //     { value: 135, label: 'Department of Trade and Industry' },
        //     { value: 136, label: 'Board of Investments' },
        //     { value: 137, label: 'Intellectual Property Office of the Philippines' },
        //     { value: 138, label: 'Department of National Defense' },
        //     { value: 139, label: 'Office of Civil Defense' },
        //     { value: 140, label: 'Department of Energy' },
        //     { value: 141, label: 'Philippine National Oil Company' },
        //     { value: 142, label: 'National Power Corporation' },
        //     { value: 143, label: 'Department of Public Works and Highways' },
        //     { value: 144, label: 'National Irrigation Administration' },
        //     { value: 145, label: 'Climate Change Commission' },
        //     { value: 146, label: 'National Water Resources Board' },
        //     { value: 147, label: 'Philippine Space Agency' },
        //     { value: 148, label: 'Maritime Industry Authority' },
        //     { value: 149, label: 'National Mapping and Resource Information Authority' },
        //     { value: 150, label: 'Mindanao Development Authority' },
        // ];
        // this.agenciesOptions = dummyData;
        // --- END OF DUMMY DATA ---

        try {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            const response = await axios.get('/get-agencies');
            this.agenciesOptions = response.data.map(item => ({
                value: item.agn_id,
                label: item.agn_name,
            }));
        } catch (error) {
            console.error('Error fetching data:', error);
        }
    },
    filterAgency(id, name){
        
        this.selectedAgencyID = id;
        this.buttonText = name;
        this.hideDropdown();
        
        //store initial global agency id
        this.globalStateAgency.globalAgencyID = id;
        //update initial global agency id
        this.updateAgency(id);
        //store in local storage
        localStorage.setItem("agencyID", id);
        localStorage.setItem("agencyName", name);
    },
    loadValues() {
        this.buttonText = this.agencyName;
    },

    checkAgency() {
            if (this.agencyID && this.agencyName) {
                this.loadValues();
            }
        }
  },
  watch: {
        agencyID: 'checkAgency',
        agencyName: 'checkAgency',
        agencyID(newVal) {
        const agency = this.agenciesOptions.find(agency => agency.value === newVal);
            if (agency) {
                this.buttonText = agency.label;
            }
        }
    },
};
</script>