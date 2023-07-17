<template>
    <div class="stepper">
        <div class="steps">
            <div
                v-for="(step, index) in steps"
                :key="index"
                :class="['step', { 'is-active': isActiveStep(index) }]"
                @click="toggleStep(index)"
            ></div>
          
        </div>
        <div class="line"></div>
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
                    label: "2024",
                },
                {
                    label: "2025",
                },
                {
                    label: "2026",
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
    position: relative;
}

.step {
    margin: 0 50px;
    margin-top: 16px;
    width: 22px;
    height: 22px;
    border-radius: 9999px;
    background-color: #fff;
    border-style: solid;
    border-width: 2px;
    border-color: #002db3;
    cursor: pointer;
}

.step.is-active {
    background-color: #002db3;
    color: #fff;
}

.line {
    position: absolute;
    top: 25px;
    left: 0;
    right: 0;
    height: 4px;
    width: 250px;
    margin-left: 50px;
    background-color: #ddd;
    z-index: -1;
}

.step.is-active ~ .line {
    background-color: #002db3;
}

.labels {
    display: flex;
    justify-content: space-between;
    width: 270px;
    margin-top: 0.5rem;
}

.step-label {
    text-align: center;
    font-size: 0.7rem;
    color: #666;
}
</style>
