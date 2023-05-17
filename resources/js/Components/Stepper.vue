<template>
  <div class="stepper">
    <div class="steps">
      <div
        v-for="(step, index) in steps"
        :key="index"
        :class="['step', { 'is-active': isActiveStep(index) }]"
        @click="toggleStep(index)">
      </div>
    </div>
    <div class="labels">
      <div v-for="(step, index) in steps" :key="index" class="step-label">
        {{ step.label }}
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      selectedSteps: [],
      steps: [
        {
          label: '2024',
        },
        {
          label: '2025',
        },
        {
          label: '2026',
        },
      ],
    };
  },
  methods: {
    toggleStep(index) {
      const stepIndex = this.selectedSteps.indexOf(index);
      if (stepIndex === -1) {
        this.selectedSteps.push(index);
      } else {
        this.selectedSteps.splice(stepIndex, 1);
      }
    },
    isActiveStep(index) {
      return this.selectedSteps.includes(index);
    },
  },
};
</script>

<style>
.stepper {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.steps {
  display: flex;
  justify-content: center;
  margin-bottom: 1rem;
}

.step {
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 0.5rem;
  width: 32px;
  height: 32px;
  border-radius: 9999px;
  background-color: #ddd;
  cursor: pointer;
}

.step.is-active {
  background-color: #3366ff;
  color: #fff;
}

.labels {
  display: flex;
  justify-content: space-between;
  width: 125px;
  margin-top: 0.5rem;
}

.step-label {
  text-align: center;
  font-size: 0.8rem;
  color: #666;
}
</style>