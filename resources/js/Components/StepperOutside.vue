<template>
    <div class="stepperout mt-1">
        <div class="flex gap-12 mx-5 justify-center align-center">
            <div
                v-for="(step, index1) in stepsout"
                :key="index1"
                @click="toggleStepOut(index1)"
                class="p-2 rounded-full border-2 border-blue-800 bg-white align-center stepsout cursor-pointer"
                :class="{ active: isActiveStep1(index1) }"
            ></div>
        </div>
        <div
            class="lineout"
            :class="{ active: selectedSteps1.length > 0 }"
        ></div>
        <div
            class="p-1 flex gap-12 mx-5 text-gray-500 justify-center text-center"
            style="font-size: 10px"
        >
            <div
                v-for="(step, index1) in stepsout"
                :key="index1"
                class="flex justify-center text-center align-center"
                @click="toggleStepOut(index1)"
                :class="{ active: isActiveStep1(index1) }"
            >
                {{ step.label }}
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            selectedSteps1: [],
            stepsout: [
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
        toggleStepOut(index1) {
            const stepIndex1 = this.selectedSteps1.indexOf(index1);
            if (stepIndex1 === -1) {
                this.selectedSteps1.push(index1);
            } else {
                this.selectedSteps1.splice(stepIndex1, 1);
            }
        },
        isActiveStep1(index1) {
            return this.selectedSteps1.includes(index1);
        },
    },
};
</script>

<style>
.stepperout {
    position: relative;
}

.stepsout {
    position: relative;
    z-index: 1;
}

.lineout {
    position: absolute;
    top: 20%;
    left: 50px;
    right: 50px; 
    height: 3px;
    background-color: #ddd;
    transform: translateY(-50%);
    transition: background-color 0.3s ease;
}

.lineout.active {
    background-color: #002db3;
}

.stepsout.active {
    background-color: #002db3;
    border-color: #002db3;
    transition: background-color 0.3s ease, border-color 0.3s ease;
}
</style>
