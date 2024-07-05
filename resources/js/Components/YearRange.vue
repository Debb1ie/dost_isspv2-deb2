<template>
  <div class="relative inline-block pr-12">
    <div>
      <button
        type="button"
        @click="toggleDropdown"
        class="block w-full pl-3 pr-10 py-2 border-gray-300 shadow-[4.0px_8.0px_8.0px_rgba(0,0,0,0.20)] sel-cy mt-3 strong"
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
    </div>
  </div>
</template>

<script>
import { inject } from 'vue';
import { mapActions } from 'vuex';

export default {
  data() {
    return {
      dropdownVisible: false,
      startYear: '',
      endYear: '',
      years: this.getYearsRange(new Date().getFullYear() + 10, 2000),
      globalState: inject('globalState')
    };
  },
  computed: {
    filteredYears() {
      if (this.startYear) {
        return this.years.filter(year => year >= this.startYear);
      }
      return this.years;
    },
    displayText() {
      if (this.startYear && this.endYear) {
        // return `CY ${this.startYear} - ${this.endYear}`;
        return `${this.startYear} - ${this.endYear}`;
      }
      // return 'Select Cycle Year';
      return 'Select Year';
    }
  },
  methods: {
    ...mapActions(['updateYears']),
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
    getYearsRange(start, end) {
      const years = [];
      for (let year = start; year >= end; year--) {
        years.push(year);
      }
      return years;
    },
    toggleDropdown() {
      this.dropdownVisible = !this.dropdownVisible;
    }
  }
};
</script>