/**
* System Name: ISSP Integrated System
* Module Name: Agency
*
* Purpose of this file:
* This component provides a dropdown for selecting an agency. The list of agencies is
* fetched from an API. The selected agency is persisted in local storage and shared
* via a global state for use in other components.
*/
<template>
    <div class="px-8 relative">
        <div ref="focusableDiv">
            <button @click="toggleDropdown" class="block w-full mx-auto p-2 border-gray-300 wrap- shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-3 strong rounded-full bg-gray-300 font-extrabold text-cyan-700" id="menu-button">
                
                <div class="flex justify-between items-center px-3">
                    <div :title="buttonText" class="flex-1 min-w-0 text-start overflow-hidden text-ellipsis whitespace-nowrap" >
                        {{ buttonText || 'Select Agency' }}
                    </div>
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

            <div v-if="isDropdownOpen" class="absolute left-0 right-0 z-50 mt-2 w-full min-w-80 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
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
import { mapActions, mapGetters } from 'vuex';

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
      this.buttonText = agencyName;
      this.globalStateAgency.globalAgencyID = agencyID;
      this.selectedAgencyID = agencyID;
    } else {
      this.fetchAgencyID();
    }
    document.addEventListener('click', this.handleClickOutside);
  },

  beforeDestroy() {
    document.removeEventListener('click', this.handleClickOutside);
  },

  computed: {
    ...mapGetters('agency', ['agencyID']),
    

    /**
    * Filters the list of agencies to exclude the currently selected one from the dropdown.
    */
    filteredAgencies() {
        return this.agenciesOptions.filter(
            agency => agency.value != this.selectedAgencyID
        );
    } // end of filteredAgencies
  },

  methods: {
    ...mapActions('agency', ['updateAgency']),

    /**
    * Retrieves the CSRF token from the meta tag in the document.
    */
    getCSRFToken() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute("content");
    }, // end of getCSRFToken


    /**
    * Closes the dropdown if a click occurs outside of the component.
    * @param {Event} event - The DOM click event.
    */
    handleClickOutside(event) {
      if (this.$refs.focusableDiv && !this.$refs.focusableDiv.contains(event.target)) {
        if(this.isDropdownOpen){
          this.hideDropdown();
        }
      }
    }, // end of handleClickOutside

    
    /**
    * Toggles the visibility of the agency dropdown.
    */
    toggleDropdown() {
        this.isDropdownOpen = !this.isDropdownOpen;
    }, // end of toggleDropdown

    
    /**
    * Explicitly closes the dropdown.
    */
    hideDropdown() {
        this.isDropdownOpen = false;
    }, // end of hideDropdown

    
    /**
    * Asynchronously fetches the agency ID for the current user.
    */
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
    }, // end of fetchAgencyID


    /**
    * Asynchronously fetches the complete list of available agencies.
    */
    async fetchAgencies(){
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
    }, // end of fetchAgencies

    
    /**
    * Sets the selected agency, updates state and local storage, then closes the dropdown.
    * @param {number} id - The ID of the selected agency.
    * @param {string} name - The name of the selected agency.
    */
    filterAgency(id, name){
        this.selectedAgencyID = id;
        this.buttonText = name;
        this.hideDropdown();
        
        this.globalStateAgency.globalAgencyID = id;
        this.updateAgency(id);
        localStorage.setItem("agencyID", id);
        localStorage.setItem("agencyName", name);
    }, // end of filterAgency
  },
};
</script>