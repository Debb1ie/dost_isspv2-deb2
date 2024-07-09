// this file serves as dynamic storing of the selected year from the side menu 
// to dynamically fetch data and display to the table
// import { createStore } from 'vuex';

const storeYear = {
  namespaced: true,
  state: {
    startYear: null,
    endYear: null
  },
  mutations: {
    setYears(state, { startYear, endYear }) {
      state.startYear = startYear;
      state.endYear = endYear;
    }
  },
  actions: {
    updateYears({ commit }, years) {
      commit('setYears', years);
    }
  },
  getters: {
    startYear: (state) => state.startYear,
    endYear: (state) => state.endYear
  }
};

export default storeYear;
