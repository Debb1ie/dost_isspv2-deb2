/**
* System Name: ISSP Integrated System
* Module Name: YearRange
*
* Purpose of this file:
* This component provides a dropdown for selecting a range of years. It allows users
* to select a start and end year, apply the selection, and clear it. The selected range
* is persisted in local storage and shared via a global state.
*/
<template>
  <div class="relative px-8">
    <div ref="focusableDiv">
      <button @click="toggleDropdown"  class="block w-full mx-auto p-2 z-50 relative border-gray-300 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-3 strong rounded-full bg-gray-300 font-bold text-cyan-700">
        <div class="flex justify-between items-center px-3">
            <div class="text-start">{{ buttonText }}</div>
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

      <div v-if="isDropdownOpen" class="absolute left-0 right-0 top-0 h-60 w-60vw min-w-72 z-10 mx-5 px-5 text-center origin-top-right rounded-3xl bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
        <div class="h-20 mt-20"  ref="targetDiv"
          :class="{ 'overflow-y-hidden': !isHovered, 'overflow-y-auto': isHovered }"
          @mouseover="isHovered = true"
          @mouseleave="isHovered = false">
          <div class="grid grid-cols-3 gap-0">
            <label v-for="year in yearList" :key="year"  
              :class="{
                'bg-white': !isSelected(year) && !isBetween(year, selectedRange),
                'bg-blue-300': isSelected(year),
                'bg-gray-300': isBetween(year, selectedRange)
              }"
              class="p-2 cursor-pointer text-cyan-800 font-bold">
              <input
              class="hidden"
              type="checkbox"
              :id="`year-${year}`"
              v-model="selectedYears"
              :value="year"
              @change="handleCheckboxChange(year)"
              >
              <span>{{ year }}</span>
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

export default {
  components: {
    VueDatePicker
  },

  data() {
    const currentYear = new Date().getFullYear() + 14;
    const initialYear = 2000;
    const yearList = [];
    for (let year = initialYear; year <= currentYear; year++) {
      yearList.push(year);
    }

    return {
      globalState: inject('globalState'),
      yearList,
      selectedYears: [], // Array to store selected years
      previouslySelectedYear: null, // Track previously selected year
      selectedRange: {
        startYear: null,
        endYear: null,
      },
      isDropdownOpen: false,
      selectedYear: null,
      buttonText: 'Select Year',
      isHovered: false
    };
  },

  mounted() {
    const startYear = localStorage.getItem("startYear");
    const endYear = localStorage.getItem("endYear");
    if (startYear && endYear) {
      this.buttonText = `${startYear} - ${endYear}`;
      this.globalState.globalStartCY = startYear;
      this.globalState.globalEndCY = endYear;
      this.selectedYears.push(parseInt(startYear));
      this.selectedYears.push(parseInt(endYear));
      this.selectedRange.startYear = startYear;
      this.selectedRange.endYear = endYear;
    }
    // Add event listener to close dropdown on outside click
    document.addEventListener('click', this.handleClickOutside);
  },

  beforeDestroy() {
    document.removeEventListener('click', this.handleClickOutside);
  },

  computed: {
    /**
    * Computes the display text for the dropdown button based on selected years.
    */
    displayText() {
      if (this.startYear && this.endYear) {
        return `${this.startYear} - ${this.endYear}`;
      }
      return 'Select Year';
    }, // end of displayText


    /**
    * Returns a function to check if a year is a selected start/end year.
    */
    isSelected() {
      return (year) => this.selectedYears.includes(year);
    }, // end of isSelected


    /**
    * Returns a function to check if a year is within the selected range.
    */
    isBetween() {
      return (year, range) => {
        if (!range || !range.startYear || !range.endYear) return false;
        return year > range.startYear && year < range.endYear;
      };
    }, // end of isBetween
  },

  methods: {
    ...mapActions('year', ['updateYears']),


    /**
    * Handles clicks outside the component to close the dropdown.
    * @param {Event} event - The click event.
    */
    handleClickOutside(event) {
      if (!this.$refs.focusableDiv.contains(event.target)) {
        if(this.isDropdownOpen == true){
          this.hideDropdown();
        }
      }
    }, // end of handleClickOutside


    /**
    * Closes the dropdown.
    */
    hideDropdown() {
        this.isDropdownOpen = false
    }, // end of hideDropdown


    /**
    * Applies the selected years, updates state and local storage, and closes the dropdown.
    */
    applySelectedYears(){
      if (this.selectedYears.length === 0) {
        this.buttonText = "Select Year";
      } else if (this.selectedYears.length === 1) {
        const year = this.selectedYears[0];
        this.buttonText = `${year} - ${year}`;
        this.globalState.globalStartCY = year;
        this.globalState.globalEndCY = year;
        this.updateYears({ startYear: year, endYear: year });
        localStorage.setItem("startYear", year);
        localStorage.setItem("endYear", year);
      } else {
        const sortedYears = [...this.selectedYears].sort();
        const startYear = sortedYears[0];
        const endYear = sortedYears[sortedYears.length - 1];
        this.buttonText = `${startYear} - ${endYear}`;
        this.globalState.globalStartCY = startYear;
        this.globalState.globalEndCY = endYear;
        this.updateYears({ startYear: startYear, endYear: endYear });
        localStorage.setItem("startYear", startYear);
        localStorage.setItem("endYear", endYear);
      }
      this.toggleDropdown();
    }, // end of applySelectedYears

    
    /**
    * Clears all selected years, resets state and local storage, and closes the dropdown.
    */
    clearSelectedYears(){
      this.selectedYears = [];
      this.previouslySelectedYear  = null;
      this.selectedRange.startYear  = null;
      this.selectedRange.endYear  = null;
      this.buttonText = "Select Year";
      const currentYear = new Date().getFullYear();
      this.updateYears({ startYear: currentYear, endYear: currentYear });
      localStorage.removeItem("startYear");
      localStorage.removeItem("endYear");
      this.toggleDropdown();
    }, // end of clearSelectedYears


    /**
    * Legacy method to handle custom year range (not used by current UI).
    */
    updateCustomYearRange() {
      if (this.startYear && this.endYear) {
        this.$emit('input', `${this.startYear}-${this.endYear}`);
        this.dropdownVisible = false;
        this.globalState.globalStartCY = this.startYear;
        this.globalState.globalEndCY = this.endYear;
        this.updateYears({ startYear: this.startYear, endYear: this.endYear });
      }
    }, // end of updateCustomYearRange


    /**
    * Handles the logic for selecting and deselecting years to define a range.
    * @param {number} selectedYear - The year that was clicked.
    */
    handleCheckboxChange(selectedYear) {
      const isSelected = this.selectedYears.includes(selectedYear);

      if (isSelected) {
        if (!this.previouslySelectedYear || this.selectedYears.length > 2) {
          this.selectedYears = [selectedYear];
          this.selectedRange.startYear = selectedYear;
          this.previouslySelectedYear = selectedYear;
        } else {
          this.selectedYears.push(selectedYear);
          const sortedYears = [...this.selectedYears].sort((a,b) => a - b);
          this.selectedRange.startYear = sortedYears[0];
          this.selectedRange.endYear = sortedYears[sortedYears.length - 1];
        }
      } else {
        const index = this.selectedYears.indexOf(selectedYear);
        if (index > -1) {
          this.selectedYears.splice(index, 1);
        }
        if (this.selectedYears.length < 2) {
            this.previouslySelectedYear = this.selectedYears[0] || null;
        }
      }
    }, // end of handleCheckboxChange

    
    /**
    * Toggles the visibility of the year selection dropdown.
    */
    toggleDropdown() {
      this.isDropdownOpen = !this.isDropdownOpen;

      if(this.isDropdownOpen){
        setTimeout(() => {
          this.$nextTick(() => {
            const targetDiv = this.$refs.targetDiv;
            const labels = targetDiv.querySelectorAll('label');
            const currentYear = new Date().getFullYear();
            const startYear = this.selectedRange.startYear;
            const targetYear = (startYear) ? startYear.toString() : currentYear.toString();
            
            for (const label of labels) {
              if (label.textContent.trim() === targetYear) {
                label.scrollIntoView({ behavior: "instant", block: "nearest" });
                return;
              }
            }
          });
        }, 100);
      }
    } // end of toggleDropdown
  }
};
</script>