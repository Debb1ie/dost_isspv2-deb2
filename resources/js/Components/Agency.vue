/**
* System Name: ISSP Integrated System
* Module Name: Agency Selector
*
* Purpose of this file:
* This component provides a dropdown for selecting an agency. The list of agencies is
* fetched from an API. The selected agency is persisted in local storage and shared
* via a global state for use in other components.
*/
<template>
    <div class="px-8">
        <div ref="focusableDiv">
            <button @click="toggleDropdown" class="block w-full mx-auto p-2 border-gray-300 wrap- shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-3 strong rounded-full bg-gray-300 font-extrabold text-cyan-700" id="menu-button">
                
                <div class="flex justify-between items-center px-3">
                    <div :title="strButtonText" class="flex-1 min-w-0 text-start overflow-hidden text-ellipsis whitespace-nowrap" >
                        {{ strButtonText || 'Select Agency' }}
                    </div>
                    <div class="text-end">
                        <font-awesome-icon
                            v-if="!blnIsDropdownOpen"
                            icon="fa-solid fa-caret-down"
                        />
                        <font-awesome-icon
                            v-if="blnIsDropdownOpen"
                            icon="fa-solid fa-caret-up"
                        />
                    </div>
                </div>
            </button>

            <div v-if="blnIsDropdownOpen" class="absolute left-0 right-0 z-50 mt-2 min-w-60 w-90vw mx-8 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                <div  class="py-1 max-h-72 overflow-y-auto" role="none">
                    <template v-if="filteredAgencies.length > 0">
                    <a
                        v-for="objAgency in filteredAgencies"
                        :key="objAgency.value"
                        class="block px-4 py-2 text-sm text-cyan-700 hover:bg-gray-200 cursor-pointer"
                        @click="filterAgency(objAgency.value, objAgency.label)"
                    >
                        {{ objAgency.label }}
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

// Constants defined as per standards to avoid "magic numbers" and hardcoded strings.
const DEFAULT_BUTTON_TEXT           = 'Select Agency';
const LOCAL_STORAGE_KEY_AGENCY_ID   = 'agencyID';
const LOCAL_STORAGE_KEY_AGENCY_NAME = 'agencyName';
const API_URL_GET_USER_AGENCY_ID    = '/get-agency-id/';
const API_URL_GET_AGENCIES          = '/get-agencies';
const CSRF_TOKEN_META_NAME          = 'csrf-token';

export default {
  data() {
    return {
        blnIsDropdownOpen    : false,
        intSelectedAgencyID  : 0,
        strButtonText        : DEFAULT_BUTTON_TEXT,
        arrAgenciesOptions   : [],
        objGlobalStateAgency : inject('globalStateAgency'),
    };
  },


  mounted()
  {
    this.fetchAgencies();

    try 
    {
        const strAgencyID = localStorage.getItem(LOCAL_STORAGE_KEY_AGENCY_ID);
        const strAgencyName = localStorage.getItem(LOCAL_STORAGE_KEY_AGENCY_NAME);
        
        if (strAgencyID) 
        {
            this.strButtonText = strAgencyName;
            this.objGlobalStateAgency.globalAgencyID = strAgencyID;
            this.intSelectedAgencyID = strAgencyID;
        } 
        else
        {
            this.fetchAgencyID();
        }
    } 
    catch (objError) 
    {
        console.error("Could not access local storage:", objError);
        this.fetchAgencyID(); // Fallback to fetching default agency
    }

    document.addEventListener('click', this.handleClickOutside);
  },


  beforeUnmount() // Vue 3 uses beforeUnmount
  {
    document.removeEventListener('click', this.handleClickOutside);
  },


  computed: {
    ...mapGetters('agency', ['agencyID']),
    

    /**
    * Filters the list of agencies to exclude the currently selected one from the dropdown.
    * @returns {array} - The filtered array of agency objects.
    */
    filteredAgencies() {
        return this.arrAgenciesOptions.filter(
            objAgency => objAgency.value != this.intSelectedAgencyID
        );
    } // end of filteredAgencies
  },


  methods: {
    ...mapActions('agency', ['updateAgency']),


    /**
    * Retrieves the CSRF token from the meta tag in the document.
    * Includes error handling for cases where the meta tag is missing.
    * @returns {string|null} - The CSRF token string or null if not found.
    */
    getCSRFToken() {
        try 
        {
            return document.querySelector(`meta[name="${CSRF_TOKEN_META_NAME}"]`).getAttribute("content");
        } 
        catch (objError) 
        {
            console.error("CSRF meta tag not found:", objError);
            return null;
        }
    }, // end of getCSRFToken


    /**
    * Closes the dropdown if a click occurs outside of the component.
    * @param {object} objEvent - The DOM click event object.
    */
    handleClickOutside(objEvent) {
      const blnClickIsOutside = (this.$refs.focusableDiv) && (this.$refs.focusableDiv.contains(objEvent.target) === false);
      if (blnClickIsOutside)
      {
        if(this.blnIsDropdownOpen)
        {
          this.hideDropdown();
        }
      }
    }, // end of handleClickOutside

    
    /**
    * Toggles the visibility of the agency dropdown.
    */
    toggleDropdown() {
        this.blnIsDropdownOpen = !this.blnIsDropdownOpen;
    }, // end of toggleDropdown

    
    /**
    * Explicitly closes the dropdown.
    */
    hideDropdown() {
        this.blnIsDropdownOpen = false;
    }, // end of hideDropdown

    
    /**
    * Asynchronously fetches the agency ID and name for the current user.
    */
    async fetchAgencyID()
    {
        axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
        
        await axios
            .get(API_URL_GET_USER_AGENCY_ID)
            .then((objResponse) => {
                let arrOutput = objResponse.data;
                arrOutput.forEach((objRow) => {
                    this.strButtonText = objRow.agn_name;
                    this.objGlobalStateAgency.globalAgencyID = objRow.agn_id;
                    this.intSelectedAgencyID = objRow.agn_id;
                });
            })
            .catch((objError) => {
                console.error('Error fetching agency ID:', objError);
            });
    }, // end of fetchAgencyID


    /**
    * Asynchronously fetches the complete list of available agencies from the API.
    */
    async fetchAgencies()
    {
        try {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = this.getCSRFToken();
            const objResponse = await axios.get(API_URL_GET_AGENCIES);
            this.arrAgenciesOptions = objResponse.data.map(objItem => ({
                value: objItem.agn_id,
                label: objItem.agn_name,
            }));
        } catch (objError) {
            console.error('Error fetching agencies list:', objError);
        }
    }, // end of fetchAgencies

    
    /**
    * Sets the selected agency, updates state and local storage, then closes the dropdown.
    * @param {number} intId - The ID of the selected agency.
    * @param {string} strName - The name of the selected agency.
    */
    filterAgency(intId, strName)
    {
        this.intSelectedAgencyID = intId;
        this.strButtonText = strName;
        this.hideDropdown();
        
        this.objGlobalStateAgency.globalAgencyID = intId;
        this.updateAgency(intId);
        
        try 
        {
            localStorage.setItem(LOCAL_STORAGE_KEY_AGENCY_ID, intId);
            localStorage.setItem(LOCAL_STORAGE_KEY_AGENCY_NAME, strName);
        }
        catch (objError) 
        {
            console.error("Could not set item in local storage:", objError);
        }
    }, // end of filterAgency
  },
};
</script>