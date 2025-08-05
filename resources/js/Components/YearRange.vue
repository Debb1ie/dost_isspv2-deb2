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
      <!-- <div v-if="isDropdownOpen" class="absolute left-0 mt-2 w-full min-w-72 z-50 origin-top-left rounded-xl bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none p-4"></div> -->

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
    <!-- <div>
      <button
        type="button"
        @click="toggleDropdown"
        class="block w-full mx-auto pl-3 pr-10 py-2 border-gray-300 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] sel-cy mt-3 strong"
        id="yearRangeButton"
        aria-expanded="true"
        aria-haspopup="true"
      >
        {{ displayText }}
      </button>
    </div>
    <div
      v-show="dropdownVisible"
      class="origin-top-right absolute left-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none ml-10"
      role="menu"
      aria-orientation="vertical"
      aria-labelledby="yearRangeButton"
    >
      <div class="py-1">
        <div class="px-4 py-3">
          <label for="startYear" class="block text-sm font-medium text-gray-700">Start Year</label>
          <select
            id="startYear"
            v-model="startYear"
            @change="updateCustomYearRange"
            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
          >
            <option value="" disabled>Select Start Year</option>
            <option v-for="year in years" :key="year" :value="year">{{ year }}</option>
          </select>
        </div>
        <div class="px-4 py-3">
          <label for="endYear" class="block text-sm font-medium text-gray-700">End Year</label>
          <select
            id="endYear"
            v-model="endYear"
            @change="updateCustomYearRange"
            :disabled="!startYear"
            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
          >
            <option value="" disabled>Select End Year</option>
            <option v-for="year in filteredYears" :key="year" :value="year">{{ year }}</option>
          </select>
        </div>
      </div>
    </div> -->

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
      // dropdownVisible: false,
      // startYear: '',
      // endYear: '',
      // years: this.getYearsRange(new Date().getFullYear() + 10, 2000),

      //select year v2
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
      // Use the retrieved value
      this.buttonText = `${startYear} - ${endYear}`;
      this.globalState.globalStartCY = startYear;
      this.globalState.globalEndCY = endYear;
      this.selectedYears.push(parseInt(startYear));
      this.selectedYears.push(parseInt(endYear));
      this.selectedRange.startYear = startYear;
      this.selectedRange.endYear = endYear;
      // Perform actions based on the value
    } else {
      // LocalStorage doesn't have a value (handle this case)
    }
    //hide dropdown on click outside of the year selection
    document.addEventListener('click', this.handleClickOutside);
  },
  beforeDestroy() {
    document.addEventListener('click', this.handleClickOutside);
  },
  computed: {
    // filteredYears() {
    //   if (this.startYear) {
    //     return this.years.filter(year => year >= this.startYear);
    //   }
    //   return this.years;
    // },
    //display selected year range as button text
    displayText() {
      if (this.startYear && this.endYear) {
        // return `CY ${this.startYear} - ${this.endYear}`;
        return `${this.startYear} - ${this.endYear}`;
      }
      // return 'Select Cycle Year';
      return 'Select Year';
    },
    //set darker color for start and end year
    isSelected() {
      return (year) => this.selectedYears.includes(year);
    },
    //set lighter color for years between the start and end year
    isBetween() {
      return (year, range) => {
        if (!range || !range.startYear || !range.endYear) return false;
        return year > range.startYear && year < range.endYear;
      };
    },
    // ...mapGetters(['year/updateYears']),
  },
  methods: {
    //dynamically update and store selected year range
    ...mapActions('year', ['updateYears']),
    // getYearsRange(start, end) {
    //   const years = [];
    //   for (let year = start; year >= end; year--) {
    //     years.push(year);
    //   }
    //   return years;
    // },
    // toggleDropdown() {
    //   this.dropdownVisible = !this.dropdownVisible;
    // },
    handleClickOutside(event) {
      if (!this.$refs.focusableDiv.contains(event.target)) {
        if(this.isDropdownOpen == true){
          this.hideDropdown();
        }
      }
    },
    hideDropdown() {
        this.isDropdownOpen = false
    },
    //set selected years to buttontext, global variable and localstorage
    applySelectedYears(){
      if (this.selectedYears.length === 0) {
        let buttonText = "Select Year";
        this.buttonText = buttonText;
        // return ;
      } else if (this.selectedYears.length === 1) {
        let year = this.selectedYears[0];
        let buttonText = `${year} - ${year}`;
        this.buttonText = buttonText;

        
        //update global variables to be use in get function upon clicking the tab in strat plan
        this.globalState.globalStartCY = year;
        this.globalState.globalEndCY = year;
        //updating the selected year should trigger getICTProjcts() 
        //in SP-ICTProjects.vue and dynamically update the displayed data in the table
        this.updateYears({ startYear: year, endYear: year });
        //store in local storage
        localStorage.setItem("startYear", year);
        localStorage.setItem("endYear", year);

        this.toggleDropdown();
        
      } else {
        const sortedYears = [...this.selectedYears].sort();
        // return `${sortedYears[0]} - ${sortedYears[1]}`;
        let buttonText = `${sortedYears[0]} - ${sortedYears[1]}`;
        this.buttonText = buttonText;

        
        //update global variables to be use in get function upon clicking the tab in strat plan
        this.globalState.globalStartCY = sortedYears[0];
        this.globalState.globalEndCY = sortedYears[1];
        //updating the selected year should trigger getICTProjcts() 
        //in SP-ICTProjects.vue and dynamically update the displayed data in the table
        this.updateYears({ startYear: sortedYears[0], endYear: sortedYears[1] });
        //store in local storage
        localStorage.setItem("startYear", sortedYears[0]);
        localStorage.setItem("endYear", sortedYears[1]);

        this.toggleDropdown();

      }

    },
    //clear selected years to buttontext, global variable and localstorage
    clearSelectedYears(){
      this.selectedYears = [];
      this.previouslySelectedYear  = null;
      this.selectedRange.startYear  = null;
      this.selectedRange.endYear  = null;
      this.buttonText = "Select Year";
      let currentYear = new Date().getFullYear();
      this.updateYears({ startYear: currentYear, endYear: currentYear });
      localStorage.clear();
      this.toggleDropdown();

    },
    //handle selection of years
    updateCustomYearRange() {
      if (this.startYear && this.endYear) {
        const customRange = `${this.startYear}-${this.endYear}`;
        this.$emit('input', customRange);
        this.dropdownVisible = false;

        //update global variables to be use in get function upon clicking the tab in strat plan
        this.globalState.globalStartCY = this.startYear;
        this.globalState.globalEndCY = this.endYear;

        //updating the selected year should trigger getICTProjcts() 
        //in SP-ICTProjects.vue and dynamically update the displayed data in the table
        this.updateYears({ startYear: this.startYear, endYear: this.endYear });
      }
    },
    handleCheckboxChange(selectedYear) {
      const isSelected = this.selectedYears.includes(selectedYear);

      // Update selection based on previously selected year and current selection state
      if (isSelected) {
        // Selecting a year
        if (!this.previouslySelectedYear || selectedYear < this.previouslySelectedYear) {
          // Start of range or new starting point
          this.selectedYears = [selectedYear];
          this.selectedRange.startYear = selectedYear;
          this.selectedRange.endYear = selectedYear;
        } else if (selectedYear > this.previouslySelectedYear) {
          // End of range or selecting within previously selected range
          this.selectedRange.endYear = selectedYear;
        }
      } else {
        // Deselecting a year
        const index = this.selectedYears.indexOf(selectedYear);
        if (index > -1) {
          this.selectedYears.splice(index, 1);
        }

        // Update range if needed after deselection
        if (this.selectedYears.length === 1) {
          this.selectedRange.startYear = this.selectedYears[0];
          this.selectedRange.endYear = this.selectedYears[0];
        } else {
          this.selectedRange.startYear = null;
          this.selectedRange.endYear = null;
        }
      }

      // Update previously selected year for future reference
      this.previouslySelectedYear = isSelected ? selectedYear : null;
    },
    updateSelectionRange(selectedYear, isSelected) {
    if (isSelected) {
      // Selecting a year
        if (!this.previouslySelectedYear || selectedYear < this.previouslySelectedYear) {
          // Start of range or new starting point
          this.selectedYears = [selectedYear];
        } else if (selectedYear > this.previouslySelectedYear) {
          // Selecting within previously selected range or new end year
          const startIndex = Math.min(this.selectedYears.indexOf(this.previouslySelectedYear), this.selectedYears.indexOf(selectedYear));
          const endIndex = Math.max(this.selectedYears.indexOf(this.previouslySelectedYear), this.selectedYears.indexOf(selectedYear)) + 1;
          // Ensure starting point remains selected
          this.selectedYears.splice(startIndex, 1, this.previouslySelectedYear);
          // Clear existing selection (if any) within the range (excluding start and end)
          this.selectedYears.splice(startIndex + 1, endIndex - startIndex - 2);
          // Add all years between previously selected and current year (inclusive)
          for (let year = this.previouslySelectedYear + 1; year < selectedYear; year++) {
            this.selectedYears.push(year);
          }
        }
      } else {
        // Deselecting a year
        const index = this.selectedYears.indexOf(selectedYear);
        if (index > -1) {
          this.selectedYears.splice(index, 1);
        }
      }
    },
    //show year selection dropdown
    toggleDropdown() {
      this.isDropdownOpen = !this.isDropdownOpen;

      if(this.isDropdownOpen == true){
        setTimeout(() => {
          this.$nextTick(() => {
            const targetDiv = this.$refs.targetDiv;
            const labels = targetDiv.querySelectorAll('label');

            let currentYear = new Date().getFullYear();
            let startYear = this.selectedRange.startYear;
            let targetYear = (startYear) ? startYear.toString() : currentYear.toString();
            
            for (const label of labels) {
              if (label.textContent.trim() === targetYear) {
                label.scrollIntoView({ behavior: "instant" });
                return; // Exit the loop after finding the first match
              }
            }
          });
        }, 100);
      }
            
    },
  }
};
</script>
