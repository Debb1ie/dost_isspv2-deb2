// this is just for FRONT END VALIDATION of disabling forms in SP and AP pages 
// you have to manipulate the middleware/backend to perfectly fix the disable/enable forms
// middleware name is app\Http\Middleware\ValidateEditableSPAP.php

import axios from 'axios';

export default {
  data() {
    return {
      userLevel: null,
      checkStatus: null,
      agency: 0,
    };
  },
  computed: {
    isDisabled() {
      //Admin cannot edit the fields
        if(this.userLevel == 1) {
            return true;
        }

        const stsStage = this.checkStatus ? this.checkStatus.sts_stage : null;
        // Will be disabled
        //(5) - Submitted
        const isDisabledCondition = stsStage == 2 || stsStage >= 4;
        return isDisabledCondition; // Corrected to return the condition directly
        
    }
  },
  created() {
    this.getAgency();
  },
  methods: {
    getAgency(){
      this.agency = localStorage.getItem("agencyID");
      this.fetchUserData(this.agency);
    },
    async fetchUserData(agency) {
      try {
        const userResponse = await axios.get('/get-sp-ap-conditions/' + agency);
        this.userLevel = userResponse.data.usr_level;
        this.checkStatus = userResponse.data.checkStatus;

      } catch (error) {
        console.error('Failed to fetch data:', error);
      }
    },
  },
};