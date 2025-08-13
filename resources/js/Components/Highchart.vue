<template>
  <div>
    <div class="chart-container">
      <div class="chart-overlay" ref="highchartsRef"></div>
      <slot></slot>
      <p class="totalVal" :class="{ lowered: isClicked }" :style="{ color: this.chartData.numColor }">{{
        this.chartData.prefix + totalDisplay }}</p>
    </div>
  </div>
</template>
<style lang="css" scoped>
.chart-container {
  position: relative;
  width: 100%;
  height: 250px;
  overflow: visible;
  /* Allow content to overflow for tooltips */
}

.chart-overlay {
  position: absolute;
  top: 95%;
  left: 50%;
  transform: translate(-50%, -90%);
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
  min-width: 100%;
  max-width: 140px;
  height: 290px;
  pointer-events: auto;
  overflow: visible;
  /* Allow tooltips to show outside */
}

.totalVal {
  position: absolute;
  top: 40%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-size: large;
  color: white;
  z-index: 10;
  align-items: baseline;
  transition: transform 0.3s ease;
}

.totalVal.lowered {
  transform: translate(-50%, 3%);
}

/* Custom tooltip styles */
:global(.highcharts-tooltip) {
  z-index: 9999 !important;
  pointer-events: none !important;
}
</style>
<script>
import Highcharts, { color } from 'highcharts';
import drilldown from 'highcharts/modules/drilldown';

drilldown(Highcharts);

export default {
  props: {
    chartData: {
      type: Object,
      required: true
    },
    disableDrilldownBreadcrumb: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      drilldownPoint: null,
      isClicked: false,
      totalDisplay: this.chartData.total,
      subtotal: 0,
      name: '',
      prevData: null
    };
  },
  mounted() {
    this.renderChart();
  },
  watch: {
    chartData: {
      handler() {
        this.updateChartData();
        if (this.drilldownPoint) {
          this.chart.series[0].chart.options.drilldown.series = this.chartData.drilldownData;
          this.chart.addSeriesAsDrilldown(this.drilldownPoint, this.chartData.drilldownData.find(series => series.id === this.drilldownPoint.drilldown));

          this.drilldownPoint = null;
        }
      },
      deep: true
    }
  },
  methods: {
    renderChart() {
      let labelFormatter; // Create a variable for our function

      if (this.chartData.useSmartDecimals) {
        // This is the formatter ONLY for the Budget chart
        labelFormatter = function () {
          return this.percentage.toFixed(2) + '%';
        };
      } else {
        // This is the formatter for ALL OTHER charts
        labelFormatter = function () {
          return this.y + '%';
        };
      }
      this.chart = Highcharts.chart(this.$refs.highchartsRef, {
        chart: {
          type: 'pie',
          backgroundColor: null,
          events: {
            drillup: this.resetPosition,
            load: this.centerText,
            redraw: this.centerText
          },
          spacingTop: 10,
          spacingBottom: 10,
          spacingLeft: 10,
          spacingRight: 10,
          width: null, // Let it auto-size
          height: 250 // Fixed height for consistency
        },
        legend: {
          enabled: true,
          itemStyle: {
            color: this.chartData.legendColor,
            cursor: this.chartData.isClickable ? 'pointer' : 'default'
          },
          scrollable: true, // Enable scrolling
          useHTML: true,
          labelFormatter: function () {
            const maxLength = 20; // Maximum characters to show
            const name = this.name;
            if (name.length > maxLength) {
              return `<span title="${name}">${name.substring(0, maxLength)}...</span>`;
            }
            return `<span title="${name}">${name}</span>`;
          }
        },
        colors: this.chartData.backgroundColor,
        credits: {
          enabled: false
        },
        title: 'none',
        legend: {
          events: {
            itemClick: function (e) {
              // 'this' = Series in legend context
              const inDrilldown = this.chart.drilldownLevels && this.chart.drilldownLevels.length > 0;

              if (inDrilldown) {
                e.preventDefault();
                return false; // Disable legend in drilldown
              }
              // Otherwise, allow normal click in top level
            }
          }
        },
        plotOptions: {
          pie: {
            innerSize: '60%',
            showInLegend: true,
            size: '120%', // Fixed size percentage for consistency
            center: ['50%', '50%'] // Center the pie chart
          },
          series: {
            borderRadius: 1,
            borderColor: 'none',
            shadow: 100,
            dataLabels: [{
              enabled: true,
              distance: 'none',
              format: '',
            }, {
              enabled: true,
              // Default distance for normal slices
              distance: -5,
              softConnector: true,
              borderRadius: 15,
              backgroundColor: 'auto',
              color: this.chartData.numColor,
              shadow: '0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1)',
              allowOverlap: true,

              formatter: function () {
                if (this.y > 0) {
                  // If slice is tiny, push the label outside
                  if (this.percentage < 5) {
                    return this.y + '%';
                  }
                  return this.y + '%';
                }
                return null;
              },

              style: {
                fontSize: '0.9em',
                textOutline: 'none',
                color: 'black',
              }
            }]

            ,
            cursor: this.chartData.isClickable ? 'pointer' : 'default',
            point: {
              events: {
                click: this.handlePointClick
              }
            }
          },
        },
        accessibility: {
          enabled: false
        },
        series: [{
          name: this.chartData.title,
          colorByPoint: true,
          data: this.chartData.mainData,
        }],
        tooltip: {
          useHTML: true,
          headerFormat: '<div style="font-size:11px; margin-bottom: 5px;">{series.name}</div>',
          pointFormat: '<div style="color:{point.color}; font-weight: bold; margin-bottom: 3px;">{point.name}</div>' +
            '<div><b>{point.value}</b> of total</div>',
          backgroundColor: 'rgba(255, 255, 255, 0.95)',
          borderColor: '#ccc',
          borderRadius: 8,
          borderWidth: 1,
          shadow: true,
          style: {
            padding: '10px',
            fontSize: '12px',
            maxWidth: '300px',
            wordWrap: 'break-word'
          },
          positioner: function (labelWidth, labelHeight, point) {
            const chart = this.chart;
            const plotLeft = chart.plotLeft;
            const plotTop = chart.plotTop;
            const plotWidth = chart.plotWidth;
            const plotHeight = chart.plotHeight;

            let x = point.plotX + plotLeft - labelWidth / 2;
            let y = point.plotY + plotTop - labelHeight - 10;

            // Adjust if tooltip goes outside chart area
            if (x < 0) {
              x = 10;
            } else if (x + labelWidth > chart.chartWidth) {
              x = chart.chartWidth - labelWidth - 10;
            }

            if (y < 0) {
              y = point.plotY + plotTop + 10;
            }

            return {
              x: x,
              y: y
            };
          }
        },
        drilldown: {
          series: this.chartData.drilldownData,
          breadcrumbs: {
            position: {
              align: 'center',
              verticalAlign: 'top',
              y: -40
            },
            buttonTheme: {
              fill: '#f7f7f7',
              padding: 8
            },
            showFullPath: true
          },
        }
      });
    },
    updateChartData() {
      const mainSeries = this.chart.series[0];

      const isNewData = JSON.stringify(this.chartData.mainData) !== JSON.stringify(this.prevData);

      if (isNewData) {
        this.totalDisplay = this.chartData.total.toLocaleString();
        this.prevData = this.chartData.mainData;
      }

      mainSeries.setData(this.chartData.mainData, false);
      this.chart.options.drilldown.series = this.chartData.drilldownData;
      this.chart.redraw();
      if (this.subtotal == 0) {
        this.totalDisplay = this.chartData.total.toLocaleString();
      }
    },
    handlePointClick(event) {
      console.log('clicked');
      if (this.chartData.isDrilldown == 0) {
        this.isClicked = true;
        this.totalValue(event.point);
      }
      if (event.point.drilldown) {
        this.isClicked = true;
        this.drilldownPoint = event.point;
        this.$emit('point-click', event.point.drilldown);
      }
    },
    resetPosition() {
      this.isClicked = false;
      this.totalDisplay = this.chartData.total.toLocaleString();
      this.$nextTick(() => {
        this.centerText();
      });
    },
    totalValue(value) {
      if (value.subtotal != undefined) {
        this.subtotal = value.subtotal;
        this.totalDisplay = this.subtotal.toLocaleString();
        this.name = value.name;
      }
      else if (value.subotal != undefined && value.name != this.name) {
        this.subtotal = 0;
      }
      else {
        this.totalDisplay = this.subtotal.toLocaleString();
      }
    },
    centerText() {
      this.$nextTick(() => {
        const chart = this.chart;
        const textElement = this.$el.querySelector('.totalVal');

        if (chart && chart.series[0] && textElement) {
          const series = chart.series[0];
          const center = series.center;
          const centerX = center[0];
          const centerY = center[1];

          // Convert chart coordinates to pixel coordinates relative to the chart container
          const chartLeft = chart.plotLeft;
          const chartTop = chart.plotTop;

          const pixelX = centerX + chartLeft;
          const pixelY = centerY + chartTop;

          // Position the text element at the exact center of the pie chart
          textElement.style.left = `${pixelX}px`;
          textElement.style.top = `${pixelY}px`;
          textElement.style.transform = this.isClicked ? 'translate(-50%, -47%)' : 'translate(-50%, -50%)';
        }
      });
    }
  }
};
</script>