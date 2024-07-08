<template>
    <div class="px-8">
        <button @click="toggleDropdown" @blur="hideDropdown" class="block w-full mx-auto p-2 border-gray-300 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] mt-3 strong rounded-full bg-gray-300 font-extrabold text-cyan-700" id="menu-button">
            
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

        <div v-if="isDropdownOpen" class="absolute left-0 right-0 z-10 mt-2 w-90vw mx-8 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
            <div class="py-1" role="none">
            <!-- Active: "bg-gray-100 text-gray-900", Not Active: "text-gray-700" -->
            <a href="#" class="block px-4 py-2 text-sm text-cyan-700 hover:bg-gray-200" role="menuitem" tabindex="-1" id="menu-item-0">Account settings</a>
            <a href="#" class="block px-4 py-2 text-sm text-cyan-700" role="menuitem" tabindex="-1" id="menu-item-1">Support</a>
            <a href="#" class="block px-4 py-2 text-sm text-cyan-700" role="menuitem" tabindex="-1" id="menu-item-2">License</a>
            </div>
        </div>
    </div>
</template>
<script>
import { inject } from 'vue';
import { mapActions } from 'vuex';

export default {
  data() {

    return {
        isDropdownOpen: false,
        filterAgency: 0,
        buttonText: 'Agency',
    };
  },
//   computed: {
//     filteredYears() {
//       if (this.startYear) {
//         return this.years.filter(year => year >= this.startYear);
//       }
//       return this.years;
//     },
//     displayText() {
//       if (this.startYear && this.endYear) {
//         // return `CY ${this.startYear} - ${this.endYear}`;
//         return `${this.startYear} - ${this.endYear}`;
//       }
//       // return 'Select Cycle Year';
//       return 'Select Year';
//     },
//     //select years v2 functions
//     isSelected() {
//       return (year) => this.selectedYears.includes(year);
//     },
//     isBetween() {
//       return (year, range) => {
//         if (!range || !range.startYear || !range.endYear) return false;
//         return year > range.startYear && year < range.endYear;
//       };
//     },
//   },
  methods: {
    ...mapActions(['updateYears']),
    toggleDropdown() {
        this.isDropdownOpen = !this.isDropdownOpen;
    },
    hideDropdown() {
        this.isDropdownOpen = false;
    },
  }
};
</script>