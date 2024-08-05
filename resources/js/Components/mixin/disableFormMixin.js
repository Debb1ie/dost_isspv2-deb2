// this is just for FRONT END VALIDATION of disabling forms in SP and AP pages 
// you have to manipulate the middleware/backend to perfectly fix the disable/enable forms
// middleware name is app\Http\Middleware\ValidateEditableSPAP.php

import axios from 'axios';

export default {
  data() {
    return {
      userLevel: null,
      checkStatus: null,
    };
  },
  computed: {
    isDisabled() {
        if(this.userLevel == 1) {
            return false;
        }

        const stsStage = this.checkStatus ? this.checkStatus.sts_stage : null;
        // Will be disabled
        //(5) - Submitted
        const isDisabledCondition = stsStage == 2 || stsStage >= 4;
        return isDisabledCondition; // Corrected to return the condition directly
        
    }
  },
  created() {
    this.fetchUserData();
  },
  methods: {
    async fetchUserData() {
      try {
        const userResponse = await axios.get('/get-sp-ap-conditions');
        this.userLevel = userResponse.data.usr_level;
        this.checkStatus = userResponse.data.checkStatus;

      } catch (error) {
        console.error('Failed to fetch data:', error);
      }
    },
  },
};