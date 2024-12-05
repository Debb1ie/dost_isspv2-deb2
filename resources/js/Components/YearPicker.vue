<template>
    <div class="relative">
        <div ref="focusableDiv">
            <button @click="toggleDropdown"  class="block w-full mx-auto p-2 z-50 relative border-white shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-3 strong rounded-lg bg-white font-extrabold text-cyan-700">
            <div class="flex justify-between items-center px-3">
                <div class="text-start">{{ buttonText }}</div>
                  <div class="text-end">
                      <font-awesome-icon
                          v-if="!isDropdownOpen"
                          icon="fa-solid fa-caret-down" @click="toggleDropdown"
                      />
                      <font-awesome-icon
                          v-if="isDropdownOpen"
                          icon="fa-solid fa-caret-up"
                      />
                  </div>
            </div>
            </button>
            <div v-if="isDropdownOpen" class="absolute left-0 right-0 top-0 h-80 w-full z-10 px-5 text-center origin-top-right rounded-3xl bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
            
            <div class="h-40 mt-20"  ref="targetDiv"
            :class="{ 'overflow-y-hidden': !isHovered, 'overflow-y-auto': isHovered }"
            @mouseover="isHovered = true"
            @mouseleave="isHovered = false">
                <div class="grid grid-cols-5 gap-0">
                <label v-for="year in yearList" :key="year"  
                    :class="{
                    'bg-white': !isSelected(year) && !isBetween(year, selectedRange),
                    'bg-blue-300': isSelected(year),
                    'bg-gray-300': isBetween(year, selectedRange)
                    }"
                    class="p-2 cursor-pointer text-cyan-800 font-extrabold">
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
            <div class="flex items-center justify-end gap-2 pt-5">
                <button @click="clearSelectedYears" class="items-center w-1/6 p-2 bg-gray-300 rounded-lg font-semibold text-black text-sm capitalize hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-15">Clear</button>
                <button @click="applySelectedYears" class=" text-white items-center w-1/6 p-2 bg-cyan-700 rounded-lg font-semibold text-sm capitalize hover:bg-cyan-800 focus:bg-cyan-800 active:bg-cyan-800  focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 transition ease-in-out duration-15">Apply</button>
            </div>
            </div>
        </div>
      
  
    </div>
  </template>
  
  <script>
  import VueDatePicker from '@vuepic/vue-datepicker';
  import '@vuepic/vue-datepicker/dist/main.css';
  export default {
    components: {
      VueDatePicker
    },
    data() {
      const currentYear = new Date().getFullYear() + 10;
      const initialYear = 1900;
      const yearList = [];
      for (let year = initialYear; year <= currentYear; year++) {
        yearList.push(year);
      }
  
      return { 
        //select year v2
        // globalState: inject('globalState'),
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
    beforeDestroy() {
      document.addEventListener('click', this.handleClickOutside);
    },
    computed: {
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
    },
    methods: {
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
      //set selected years to buttontext
      applySelectedYears(){
        if (this.selectedYears.length === 0) {
          let buttonText = "Select Year";
          this.buttonText = buttonText;
        } else if (this.selectedYears.length === 1) {
          let year = this.selectedYears[0];
          let buttonText = `${year} - ${year}`;
          this.buttonText = buttonText;
          this.sendData(); 
          this.toggleDropdown();
        } else {
          const sortedYears = [...this.selectedYears].sort();
          let buttonText = `${sortedYears[0]} - ${sortedYears[1]}`;
          this.buttonText = buttonText;
          this.sendData(); 
          this.toggleDropdown();
        }
      },
      // Pass data
      sendData() {
        const data = {
            startYear: this.selectedRange['startYear'],
            endYear: this.selectedRange['endYear']
        };
        this.$emit('years-updated', data);
      },
      //clear selected years to buttontext
      clearSelectedYears(){
        this.selectedYears = [];
        this.previouslySelectedYear  = null;
        this.selectedRange.startYear  = null;
        this.selectedRange.endYear  = null;
        this.buttonText = "Select Year";
        this.toggleDropdown();
  
      },
      //handle selection of years
      updateCustomYearRange() {
        if (this.startYear && this.endYear) {
          const customRange = `${this.startYear}-${this.endYear}`;
          this.$emit('input', customRange);
          this.dropdownVisible = false;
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