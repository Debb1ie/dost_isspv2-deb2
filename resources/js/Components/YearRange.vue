/**
* System Name: ISSP Integrated System
* Module Name: Year Range Selector
*
* Purpose of this file:
* This component provides a dropdown for selecting a range of years. It allows users
* to select a start and end year, apply the selection, and clear it. The selected range
* is persisted in local storage and shared with other components via a global state provider.
*/
<template>
  <div class="relative px-8">
    <div ref="focusableDiv">
      <button @click="toggleDropdown"  class="block w-full mx-auto p-2 z-50 relative border-gray-300 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-3 strong rounded-full bg-gray-300 font-bold text-cyan-700">
        <div class="flex justify-between items-center px-3">
            <div class="text-start">{{ strButtonText }}</div>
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

      <div v-if="blnIsDropdownOpen" class="absolute left-0 right-0 top-0 h-60 w-60vw min-w-72 z-10 mx-5 px-5 text-center origin-top-right rounded-3xl bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
        <div class="h-20 mt-20"  ref="targetDiv"
          :class="{ 'overflow-y-hidden': !blnIsHovered, 'overflow-y-auto': blnIsHovered }"
          @mouseover="blnIsHovered = true"
          @mouseleave="blnIsHovered = false">
          <div class="grid grid-cols-3 gap-0">
            <label v-for="intYear in arrYearList" :key="intYear"  
              :class="{
                'bg-white': !isSelected(intYear) && !isBetween(intYear, objSelectedRange),
                'bg-blue-300': isSelected(intYear),
                'bg-gray-300': isBetween(intYear, objSelectedRange)
              }"
              class="p-2 cursor-pointer text-cyan-800 font-bold">
              <input
              class="hidden"
              type="checkbox"
              :id="`year-${intYear}`"
              v-model="arrSelectedYears"
              :value="intYear"
              @change="handleCheckboxChange(intYear)"
              >
              <span>{{ intYear }}</span>
            </label>
          </div>
        </div>

        <div class="flex items-center justify-center gap-2 pt-5">
          <button @click="clearSelectedYears" class="items-center w-full p-2 bg-gray-300 rounded-lg font-semibold text-black text-sm capitalize hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-15">Clear</button>
          <button @click="applySelectedYears" class=" text-white items-center w-full p-2 bg-cyan-700 rounded-lg font-semibold text-sm capitalize hover:bg-cyan-800 focus:bg-cyan-800 active:bg-cyan-800  focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-15">Apply</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { inject } from 'vue';
import { mapActions } from 'vuex';
import VueDatePicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css';

// Constants defined as per standards to avoid "magic numbers" and hardcoded strings.
const INITIAL_YEAR               = 2000;
const FUTURE_YEAR_OFFSET         = 14;
const SCROLL_TIMEOUT_MS          = 100;
const LOCAL_STORAGE_KEY_START_YR = "startYear";
const LOCAL_STORAGE_KEY_END_YR   = "endYear";
const DEFAULT_BUTTON_TEXT        = 'Select Year';

export default {
  components: {
    VueDatePicker
  },


  data()
  {
    const intCurrentYear = new Date().getFullYear() + FUTURE_YEAR_OFFSET;
    const arrYearList = [];
    for (let intYear = INITIAL_YEAR; intYear <= intCurrentYear; intYear++) {
      arrYearList.push(intYear);
    }

    return {
      objGlobalState          : inject('globalState'),
      arrYearList,
      arrSelectedYears        : [],
      intPreviouslySelectedYr : null,
      objSelectedRange        : {
        startYear: null,
        endYear: null,
      },
      blnIsDropdownOpen       : false,
      intSelectedYear         : null,
      strButtonText           : DEFAULT_BUTTON_TEXT,
      blnIsHovered            : false,
    };
  }, // end of data


  mounted()
  {
    try 
    {
      const strStartYear = localStorage.getItem(LOCAL_STORAGE_KEY_START_YR);
      const strEndYear = localStorage.getItem(LOCAL_STORAGE_KEY_END_YR);

      if (strStartYear && strEndYear) 
      {
        this.strButtonText = `${strStartYear} - ${strEndYear}`;
        this.objGlobalState.globalStartCY = strStartYear;
        this.objGlobalState.globalEndCY = strEndYear;
        this.arrSelectedYears.push(parseInt(strStartYear));
        this.arrSelectedYears.push(parseInt(strEndYear));
        this.objSelectedRange.startYear = strStartYear;
        this.objSelectedRange.endYear = strEndYear;
      }
    } 
    catch (objError) 
    {
      console.error("Could not access local storage to get years:", objError);
    }

    // Add event listener to close dropdown on outside click
    document.addEventListener('click', this.handleClickOutside);
  }, // end of mounted


  beforeUnmount() // Use beforeUnmount for Vue 3
  {
    document.removeEventListener('click', this.handleClickOutside);
  }, // end of beforeUnmount


  computed: {
    /**
    * Returns a function to check if a year is a selected start/end year.
    * @returns {function} A function that accepts a year and returns a boolean.
    */
    isSelected() {
      return (intYear) => this.arrSelectedYears.includes(intYear);
    }, // end of isSelected


    /**
    * Returns a function to check if a year is within the selected range (exclusive).
    * @returns {function} A function that accepts a year and a range object and returns a boolean.
    */
    isBetween() {
      return (intYear, objRange) => {
        if (!objRange || !objRange.startYear || !objRange.endYear) return false;
        
        return intYear > objRange.startYear && intYear < objRange.endYear;
      };
    }, // end of isBetween
  }, // end of computed


  methods: {
    ...mapActions('year', ['updateYears']),


    /**
    * Handles clicks outside the component to close the dropdown.
    * @param {object} objEvent - The click event object.
    */
    handleClickOutside(objEvent) {
      const blnIsOutside = (this.$refs.focusableDiv.contains(objEvent.target) === false);
      if (blnIsOutside) 
      {
        if(this.blnIsDropdownOpen === true)
        {
          this.hideDropdown();
        }
      }
    }, // end of handleClickOutside


    /**
    * Closes the dropdown menu.
    */
    hideDropdown() {
        this.blnIsDropdownOpen = false
    }, // end of hideDropdown


    /**
    * Applies the selected years, updates state and local storage, then closes the dropdown.
    */
    applySelectedYears()
    {
      try 
      {
        const blnNoYearsSelected = (this.arrSelectedYears.length === 0);
        const blnOneYearSelected = (this.arrSelectedYears.length === 1);

        if (blnNoYearsSelected) 
        {
          this.strButtonText = DEFAULT_BUTTON_TEXT;
        }
        else if (blnOneYearSelected)
        {
          const intYear = this.arrSelectedYears[0];
          this.strButtonText = `${intYear} - ${intYear}`;
          this.objGlobalState.globalStartCY = intYear;
          this.objGlobalState.globalEndCY = intYear;
          this.updateYears({ startYear: intYear, endYear: intYear });
          localStorage.setItem(LOCAL_STORAGE_KEY_START_YR, intYear);
          localStorage.setItem(LOCAL_STORAGE_KEY_END_YR, intYear);
        }
        else 
        {
          const arrSortedYears = [...this.arrSelectedYears].sort();
          const intStartYear = arrSortedYears[0];
          const intEndYear = arrSortedYears[arrSortedYears.length - 1];
          this.strButtonText = `${intStartYear} - ${intEndYear}`;
          this.objGlobalState.globalStartCY = intStartYear;
          this.objGlobalState.globalEndCY = intEndYear;
          this.updateYears({ startYear: intStartYear, endYear: intEndYear });
          localStorage.setItem(LOCAL_STORAGE_KEY_START_YR, intStartYear);
          localStorage.setItem(LOCAL_STORAGE_KEY_END_YR, intEndYear);
        }
      }
      catch (objError)
      {
        console.error("Could not access local storage to apply years:", objError);
      }
      this.toggleDropdown();
    }, // end of applySelectedYears

    
    /**
    * Clears all selected years, resets state and local storage, then closes the dropdown.
    */
    clearSelectedYears()
    {
      this.arrSelectedYears = [];
      this.intPreviouslySelectedYr  = null;
      this.objSelectedRange.startYear  = null;
      this.objSelectedRange.endYear  = null;
      this.strButtonText = DEFAULT_BUTTON_TEXT;
      
      try
      {
        const intCurrentYear = new Date().getFullYear();
        this.updateYears({ startYear: intCurrentYear, endYear: intCurrentYear });
        localStorage.removeItem(LOCAL_STORAGE_KEY_START_YR);
        localStorage.removeItem(LOCAL_STORAGE_KEY_END_YR);
      }
      catch (objError)
      {
        console.error("Could not access local storage to clear years:", objError);
      }
      this.toggleDropdown();
    }, // end of clearSelectedYears


    /**
    * Handles the logic for selecting and deselecting years to define a range.
    * @param {number} intSelectedYear - The year that was clicked.
    */
    handleCheckboxChange(intSelectedYear)
    {
      const blnIsAlreadySelected = this.arrSelectedYears.includes(intSelectedYear);

      if (blnIsAlreadySelected) 
      {
        const blnIsNewSelection = (!this.intPreviouslySelectedYr || (this.arrSelectedYears.length > 2));
        if (blnIsNewSelection) 
        {
          this.arrSelectedYears = [intSelectedYear];
          this.objSelectedRange.startYear = intSelectedYear;
          this.intPreviouslySelectedYr = intSelectedYear;
        } 
        else
        {
          this.arrSelectedYears.push(intSelectedYear);
          const arrSortedYears = [...this.arrSelectedYears].sort((a,b) => a - b);
          this.objSelectedRange.startYear = arrSortedYears[0];
          this.objSelectedRange.endYear = arrSortedYears[arrSortedYears.length - 1];
        }
      } 
      else 
      {
        const intIndex = this.arrSelectedYears.indexOf(intSelectedYear);
        if (intIndex > -1) 
        {
          this.arrSelectedYears.splice(intIndex, 1);
        }
        if (this.arrSelectedYears.length < 2) 
        {
            this.intPreviouslySelectedYr = this.arrSelectedYears[0] || null;
        }
      }
    }, // end of handleCheckboxChange

    
    /**
    * Toggles the visibility of the year selection dropdown and scrolls to the selected year.
    */
    toggleDropdown() 
    {
      this.blnIsDropdownOpen = !this.blnIsDropdownOpen;

      if(this.blnIsDropdownOpen)
      {
        setTimeout(() => {
          this.$nextTick(() => {
            const elTargetDiv = this.$refs.targetDiv;
            if (!elTargetDiv) return; // Guard against element not being ready
            
            const arrLabels = elTargetDiv.querySelectorAll('label');
            const strCurrentYear = new Date().getFullYear().toString();
            const strTargetYear = (this.objSelectedRange.startYear) 
                                ? this.objSelectedRange.startYear.toString() 
                                : strCurrentYear;
            
            for (const elLabel of arrLabels) 
            {
              if (elLabel.textContent.trim() === strTargetYear)
              {
                elLabel.scrollIntoView({ behavior: "instant", block: "nearest" });
                return;
              }
            }
          });
        }, SCROLL_TIMEOUT_MS);
      }
    } // end of toggleDropdown
  }, // end of methods
};
</script>