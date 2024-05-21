<template>
    <div class="chart-container">
        <canvas ref="chartCanvas"></canvas>
        <div class="chart-overlay">
            <slot></slot>
        </div>
    </div>
</template>

<script>
import Chart from 'chart.js/auto';

export default {
    props: {
        chartData: {
            type: Object,
            required: true
        },
    },
    mounted() {
        this.renderChart();
    },
    watch: {
        // re-render the chart when it changes
        chartData: {
            handler() {
                this.renderChart();
            },
            deep: true // 
        }
    },
    methods: {
        renderChart() {
            const ctx = this.$refs.chartCanvas.getContext('2d');
            // clear the previous chart instance if it exists
            if (this.chartInstance) {
                this.chartInstance.destroy();
            }
            // render the new chart
            this.chartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: this.chartData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                // color: 'rgb(39,128,158)'
                                color: 'black'
                            },
                            padding: {
                                top: 20,
                            }
                        }
                    },
                    elements: {
                        arc: {
                            borderWidth: 0.3,
                            borderColor: 'gray-200'
                        }
                    },
                    cutout: '60%' 
                }
            });
        },
    }
}
</script>

<style>
.chart-container {
    position: relative;
    width: 100%;
    height: 200px;
}

.chart-overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -90%);
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    pointer-events: none; 
}
</style>
